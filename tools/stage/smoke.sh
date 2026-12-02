#!/usr/bin/env bash
# Local smoke test of the stage image (#81): npm run stage:smoke. Needs Docker; not in CI (ADR 0010).
#
#   1. build + first start on an empty database → preview gate (#82): 403 + noindex without the
#      token, wp-login.php open, ?preview_mode=<token> → 302 + cookie → home 200 (all front-end requests
#      below go through that cookie jar), pw-theme active, shipped plugins active,
#      seed ran (Lokalizacje exist), staging environment, file edits disabled, noindex (meta robots,
#      robots.txt) and no GTM (#83), Aktualności under /aktualnosci/ (ADR 0016), WP Mail SMTP set up
#      from the PW_SMTP_* constants (no mail is sent);
#   2. add a page and an upload, change a theme file, rebuild and recreate (= redeploy) → the new
#      theme file is served, page and upload survive, second start runs migrations only;
#   3. always (also on failure / Ctrl+C): down --volumes --remove-orphans --rmi local + prune of the
#      project's dangling images (ADR 0015). Compose project: pw-test-stage.
set -Eeuo pipefail

cd "$(dirname "$0")/../.."

PROJECT=pw-test-stage
export PW_STAGE_PORT="${PW_STAGE_PORT:-8080}"
URL="http://localhost:$PW_STAGE_PORT"
MARKER=theme/assets/pw-smoke.txt
JAR="$(mktemp -t pw-stage-smoke.XXXXXX)"
TOKEN="smoke-$(date +%s)-$RANDOM"

secret() {
	openssl rand -hex 24
}
WORDPRESS_DB_PASSWORD="$(secret)"
export WORDPRESS_DB_PASSWORD
for name in AUTH SECURE_AUTH LOGGED_IN NONCE; do
	export "WORDPRESS_${name}_KEY=$(secret)" "WORDPRESS_${name}_SALT=$(secret)"
done
PW_PREVIEW_TOKEN="$(secret)"
PW_ADMIN_PASSWORD="$(secret)"
export PW_PREVIEW_TOKEN PW_ADMIN_PASSWORD PW_ADMIN_USER=admin PW_ADMIN_EMAIL=admin@example.com
export PW_SITE_TITLE='Stage smoke'
export PW_SITE_URL="$URL"
# WP Mail SMTP constants only (compose.yml); the smoke test never sends mail.
PW_SMTP_PASSWORD="$(secret)"
export PW_SMTP_PASSWORD PW_SMTP_HOST=smtp.example.test PW_SMTP_USER=smoke@example.test
export PW_SMTP_FROM=stage@example.test PW_SMTP_FROM_NAME='Stage smoke mail'

compose() {
	docker compose -p "$PROJECT" -f compose.yml -f compose.local.yml "$@"
}

wp_cli() {
	compose exec -T wordpress wp --allow-root "$@"
}

cleanup() {
	local code=$?
	trap - EXIT INT TERM
	if [ "$code" -ne 0 ]; then
		echo "--- wordpress logs ---" >&2
		compose logs --no-color --tail=80 wordpress >&2 || true
	fi
	rm -f "$MARKER" "$JAR"
	echo "# cleanup: $PROJECT" >&2
	compose down --volumes --remove-orphans --rmi local >/dev/null 2>&1 || true
	docker image prune -f --filter label=pw.image=stage >/dev/null 2>&1 || true
	exit "$code"
}
trap cleanup EXIT
trap 'exit 130' INT TERM

fail() {
	echo "FAIL: $*" >&2
	exit 1
}

ok() {
	echo "ok - $*"
}

# HTTP status with the preview cookie jar (empty until check_preview_gate).
status() {
	curl -s -b "$JAR" -o /dev/null -w '%{http_code}' "$1"
}

# Value of a response header (case-insensitive name), without the jar unless given as $3.
header() {
	curl -s -o /dev/null -D - ${3:+-b "$3"} "$1" | tr -d '\r' \
		| sed -n "s/^$2: //Ip" | tail -n 1
}

expect_equal() {
	[ "$2" = "$3" ] || fail "$1: expected '$3', got '$2'"
	ok "$1"
}

up() {
	compose up -d --build --wait --wait-timeout 300 || fail 'stack did not become healthy'
}

# Noindex and no analytics on stage from WP_ENVIRONMENT_TYPE=staging (#83, ADR 0006), through the
# preview cookie jar: meta robots from the theme, robots.txt disallows everything, no GTM.
check_noindex() {
	local home
	home="$(curl -fsS -b "$JAR" "$URL/")"
	grep -q "<meta name='robots' content='noindex, nofollow'" <<<"$home" || fail 'noindex: meta robots'
	ok 'noindex: meta robots'
	grep -q 'googletagmanager\.com' <<<"$home" && fail 'no GTM: googletagmanager.com in the home page'
	ok 'no GTM on stage'
	# /robots.txt: the entrypoint sets pretty permalinks on install, so core's rewrite works.
	curl -fsS -b "$JAR" "$URL/robots.txt" | grep -qx 'Disallow: /' || fail 'noindex: robots.txt Disallow: /'
	ok 'noindex: robots.txt Disallow: /'
}

# WP Mail SMTP reads its settings from the WPMS_* constants built from PW_SMTP_* (compose.yml), not the database.
check_smtp() {
	# shellcheck disable=SC2016 # PHP code, expanded by PHP, not the shell.
	local php='$o = \WPMailSMTP\Options::init(); echo implode( "|", array(
		$o->get( "mail", "mailer" ), $o->get( "smtp", "host" ), $o->get( "smtp", "port" ),
		$o->get( "smtp", "encryption" ), (int) $o->get( "smtp", "auth" ), $o->get( "smtp", "user" ),
		$o->get( "mail", "from_email" ), $o->get( "mail", "from_name" ),
		$o->get( "smtp", "pass" ) === getenv( "PW_SMTP_PASSWORD" ) ? "pass" : "no pass" ) );'
	expect_equal 'smtp: settings from constants' "$(wp_cli eval "$php")" \
		'smtp|smtp.example.test|587|tls|1|smoke@example.test|stage@example.test|Stage smoke mail|pass'
}

# Aktualności under /aktualnosci/ (ADR 0016): the posts page, a seeded post and the category
# archive, whose rules are only right when the flush ran apart from the structure change.
check_aktualnosci() {
	local post category
	post="$(wp_cli post list --post_type=post --post_status=publish --field=post_name --posts_per_page=1)"
	category="$(wp_cli term list category --field=slug --number=1)"
	expect_equal 'permalinks: posts page' "$(status "$URL/aktualnosci/")" 200
	expect_equal "permalinks: post /aktualnosci/$post/" "$(status "$URL/aktualnosci/$post/")" 200
	expect_equal "permalinks: category /aktualnosci/category/$category/" \
		"$(status "$URL/aktualnosci/category/$category/")" 200
	# No rewrite rule matches a top-level unknown slug: Apache still answers 404, not the home page
	# (Playground needs a mu-plugin for that, tests/README.md).
	expect_equal 'permalinks: unknown URL 404' "$(status "$URL/nie-ma-takiej-strony/")" 404
}

# Preview gate (#82, ADR 0006): no token → 403 + noindex, token → 302 + cookie → 200.
check_preview_gate() {
	expect_equal 'gate: no token' "$(curl -s -o /dev/null -w '%{http_code}' "$URL/")" 403
	expect_equal 'gate: 403 noindex' "$(header "$URL/" X-Robots-Tag)" 'noindex, nofollow'
	expect_equal 'gate: 403 no-store' "$(header "$URL/" Cache-Control)" no-store
	curl -s "$URL/" | grep -q 'Strona w przygotowaniu' || fail 'gate: 403 page body'
	ok 'gate: 403 page body'
	expect_equal 'gate: wrong token' \
		"$(curl -s -o /dev/null -w '%{http_code}' "$URL/?preview_mode=wrong")" 403
	expect_equal 'gate: wp-login.php open' "$(curl -s -o /dev/null -w '%{http_code}' "$URL/wp-login.php")" 200

	local redirect
	redirect="$(curl -s -c "$JAR" -o /dev/null -w '%{http_code} %{redirect_url}' \
		"$URL/?preview_mode=$PW_PREVIEW_TOKEN")"
	expect_equal 'gate: token redirects without the parameter' "$redirect" "302 $URL/"
	grep -q 'pw_preview' "$JAR" || fail 'gate: no pw_preview cookie'
	ok 'gate: pw_preview cookie set'
	expect_equal 'gate: cookie lets through' "$(status "$URL/")" 200
	expect_equal 'gate: 200 noindex' "$(header "$URL/" X-Robots-Tag "$JAR")" 'noindex, nofollow'
}

if curl -s -o /dev/null --max-time 2 "$URL/"; then
	trap - EXIT
	rm -f "$JAR"
	echo "Port $PW_STAGE_PORT is in use: PW_STAGE_PORT=<port> npm run stage:smoke" >&2
	exit 1
fi
rm -f "$MARKER"

echo "# first start (empty database)"
up
check_preview_gate
expect_equal 'home page' "$(status "$URL/")" 200
expect_equal 'active theme' "$(wp_cli theme list --status=active --field=name)" pw-theme
shipped="$(compose exec -T wordpress ls /opt/pw/plugins | sort | tr '\n' ' ')"
active="$(wp_cli plugin list --status=active --field=name | sort | tr '\n' ' ')"
expect_equal 'shipped plugins active' "$active" "$shipped"
lokalizacje="$(wp_cli post list --post_type=lokalizacja --post_status=publish --format=count)"
[ "$lokalizacje" -gt 0 ] || fail "seed: no Lokalizacje"
ok "seed ran ($lokalizacje Lokalizacje)"
expect_equal 'environment type' "$(wp_cli eval 'echo wp_get_environment_type();')" staging
expect_equal 'file edits disabled' \
	"$(wp_cli eval 'echo DISALLOW_FILE_EDIT && DISALLOW_FILE_MODS ? "yes" : "no";')" yes
check_noindex
check_aktualnosci
check_smtp

echo "# content added on stage"
page_id="$(wp_cli post create --post_type=page --post_status=publish --post_title='Smoke page' --porcelain)"
compose exec -T -u www-data wordpress sh -c \
	"echo '$TOKEN' > /var/www/html/wp-content/uploads/pw-smoke-upload.txt" \
	|| fail 'uploads not writable by www-data'
[ "$(status "$URL/wp-content/themes/pw-theme/assets/pw-smoke.txt")" != 200 ] \
	|| fail 'theme file served before redeploy'
ok 'theme file absent before redeploy'

echo "# redeploy with a changed theme"
echo "$TOKEN" > "$MARKER"
up
expect_equal 'new theme file served' \
	"$(curl -fsS "$URL/wp-content/themes/pw-theme/assets/pw-smoke.txt")" "$TOKEN"
expect_equal 'page kept' "$(wp_cli post get "$page_id" --field=post_title)" 'Smoke page'
expect_equal 'upload kept' "$(curl -fsS "$URL/wp-content/uploads/pw-smoke-upload.txt")" "$TOKEN"
logs="$(compose logs --no-color --no-log-prefix wordpress)"
if grep -q 'installing WordPress\|seed:' <<<"$logs"; then
	fail 'second start installed or seeded again'
fi
grep -q 'migration(s) run' <<<"$logs" || fail 'second start did not run migrations'
ok 'second start: migrations only'
expect_equal 'home page after redeploy' "$(status "$URL/")" 200

echo "# stage:smoke passed"
