#!/usr/bin/env bash
# Stage image entrypoint (#81, ADR 0006/0011). Wraps the official WordPress entrypoint:
#   1. official docker-ensure-installed.sh: core into an empty /var/www/html, wp-config.php from WORDPRESS_*;
#   2. core, theme, plugins and mu-plugins synced from the image (outside the volume) on every start;
#   3. empty database: core install, /aktualnosci/%postname%/ permalinks (ADR 0016), theme + shipped plugins, `wp pw seed`;
#      always `wp pw migrate`;
#   4. exec CMD (apache2-foreground).
# Sourcing the file only defines the functions (tools/stage/entrypoint.test.mjs); executing it runs pw_main.

PW_OPT="${PW_OPT:-/opt/pw}"
WP_ROOT="${WP_ROOT:-/var/www/html}"
WP_SRC="${WP_SRC:-/usr/src/wordpress}"

pw_log() {
	echo "[pw-entrypoint] $*" >&2
}

pw_wp() {
	wp --path="$WP_ROOT" --allow-root "$@"
}

# Polls the database (WORDPRESS_DB_* through PHP mysqli: the image has no mysql client) for
# PW_DB_TIMEOUT seconds, every PW_DB_INTERVAL seconds.
pw_wait_for_db() {
	local deadline=$(( SECONDS + ${PW_DB_TIMEOUT:-90} ))
	until php "$PW_OPT/bin/db-ready.php"; do
		if [ "$SECONDS" -ge "$deadline" ]; then
			pw_log "database not reachable after ${PW_DB_TIMEOUT:-90}s (WORDPRESS_DB_HOST=${WORDPRESS_DB_HOST:-})"
			return 1
		fi
		sleep "${PW_DB_INTERVAL:-2}"
	done
}

# $wp_version from a wp-includes/version.php (empty when the file is missing).
pw_core_version() {
	[ -f "$1" ] || return 0
	sed -n "s/^\$wp_version = '\(.*\)';.*/\1/p" "$1"
}

# The image declares VOLUME /var/www/html and Compose keeps anonymous volumes on recreate, so a new
# image tag would never reach core files. Replace them when the versions differ.
pw_sync_core() {
	local image site
	image="$(pw_core_version "$WP_SRC/wp-includes/version.php")"
	site="$(pw_core_version "$WP_ROOT/wp-includes/version.php")"
	if [ -z "$image" ] || [ -z "$site" ] || [ "$image" = "$site" ]; then
		return 0
	fi
	pw_log "core: $site -> $image"
	rsync -a --checksum --delete --exclude=/wp-content --exclude=/wp-config.php "$WP_SRC/" "$WP_ROOT/"
}

# Theme, shipped plugins and mu-plugins live in the image ($PW_OPT), outside the volume: copied on every start.
pw_sync_wp_content() {
	local content="$WP_ROOT/wp-content"
	local slug
	mkdir -p "$content/themes/pw-theme" "$content/plugins" "$content/mu-plugins"
	rsync -a --checksum --delete "$PW_OPT/theme/" "$content/themes/pw-theme/"
	while IFS= read -r slug; do
		rsync -a --checksum --delete "$PW_OPT/plugins/$slug/" "$content/plugins/$slug/"
	done < <( pw_plugin_slugs )
	if [ -d "$PW_OPT/mu-plugins" ]; then
		rsync -a --checksum --delete --exclude=.gitkeep "$PW_OPT/mu-plugins/" "$content/mu-plugins/"
	fi
	pw_log "synced theme, plugins ($(pw_plugin_slugs | tr '\n' ' '| sed 's/ $//')) and mu-plugins"
}

# `wp pw seed` without --force: exit 1 = database not empty (skip), anything else non-zero = failure.
pw_seed() {
	local code=0
	pw_wp pw seed || code=$?
	case "$code" in
		0) pw_log 'seed: done' ;;
		1) pw_log 'seed: skipped (database not empty)' ;;
		*)
			pw_log "seed: failed (exit $code)"
			return "$code"
			;;
	esac
}

# Slugs of the plugins shipped in the image (directories of $PW_OPT/plugins), one per line.
pw_plugin_slugs() {
	local dir
	for dir in "$PW_OPT"/plugins/*/; do
		[ -d "$dir" ] || continue
		basename "$dir"
	done
}

pw_require_env() {
	local name
	for name in "$@"; do
		if [ -z "${!name:-}" ]; then
			pw_log "missing environment variable $name (needed to install WordPress)"
			return 1
		fi
	done
}

pw_install() {
	pw_require_env PW_SITE_URL PW_ADMIN_USER PW_ADMIN_EMAIL PW_ADMIN_PASSWORD
	pw_log 'empty database: installing WordPress'
	pw_wp core install \
		--url="$PW_SITE_URL" \
		--title="${PW_SITE_TITLE:-Stage}" \
		--admin_user="$PW_ADMIN_USER" \
		--admin_email="$PW_ADMIN_EMAIL" \
		--admin_password="$PW_ADMIN_PASSWORD" \
		--skip-email
	# Pretty permalinks (as on production, ADR 0016): /robots.txt and posts under /aktualnosci/.
	# WP-CLI flushes the rules in a separate process, as the taxonomy rules need. The official
	# image writes the WordPress .htaccess rules.
	pw_wp rewrite structure '/aktualnosci/%postname%/'
	pw_wp theme activate pw-theme

	local slugs=()
	local slug
	while IFS= read -r slug; do
		slugs+=( "$slug" )
	done < <( pw_plugin_slugs )
	if [ "${#slugs[@]}" -gt 0 ]; then
		pw_wp plugin activate "${slugs[@]}"
	fi
}

# Empty database: install + theme + plugins, migrate, seed. Installed: migrate only.
pw_setup_site() {
	local fresh=0
	if ! pw_wp core is-installed; then
		fresh=1
		pw_install
	fi
	pw_wp pw migrate
	if [ "$fresh" = 1 ]; then
		pw_seed
	fi
}

# Directories created by this script as root, and the fresh named `uploads` volume, belong to Apache.
pw_fix_ownership() {
	[ "$(id -u)" = 0 ] || return 0
	local content="$WP_ROOT/wp-content"
	mkdir -p "$content/uploads"
	chown www-data:www-data "$content" "$content/themes" "$content/plugins" "$content/mu-plugins" "$content/uploads"
}

pw_main() {
	set -Eeuo pipefail
	cd "$WP_ROOT"
	# Official entrypoint in "prepare only" mode: copies core into an empty volume, writes wp-config.php.
	docker-ensure-installed.sh true
	pw_sync_core
	pw_sync_wp_content
	pw_fix_ownership
	pw_wait_for_db
	pw_setup_site
	pw_log "starting: $*"
	exec "$@"
}

if [ "${BASH_SOURCE[0]}" = "$0" ]; then
	pw_main "$@"
fi
