#!/usr/bin/env bash
# Local smoke test of the stage image (#81): npm run stage:smoke. Needs Docker; not in CI (ADR 0010).
#
#   1. build + first start on an empty database → home 200, pw-theme active, shipped plugins active,
#      seed ran (Lokalizacje exist), staging environment, file edits disabled;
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
	rm -f "$MARKER"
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

status() {
	curl -s -o /dev/null -w '%{http_code}' "$1"
}

expect_equal() {
	[ "$2" = "$3" ] || fail "$1: expected '$3', got '$2'"
	ok "$1"
}

up() {
	compose up -d --build --wait --wait-timeout 300 || fail 'stack did not become healthy'
}

# TODO(#83): noindex on stage – expect `X-Robots-Tag: noindex` (or meta robots) once the theme sends it.
check_noindex() {
	:
}

# TODO(#82): preview gate – expect the gate without the token and the page with PW_PREVIEW_TOKEN.
check_preview_gate() {
	:
}

if curl -s -o /dev/null --max-time 2 "$URL/"; then
	trap - EXIT
	echo "Port $PW_STAGE_PORT is in use: PW_STAGE_PORT=<port> npm run stage:smoke" >&2
	exit 1
fi
rm -f "$MARKER"

echo "# first start (empty database)"
up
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
check_preview_gate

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
