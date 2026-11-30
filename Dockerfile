# Stage image for Coolify (#81, ADR 0006/0011). Built on the server from the repo: `docker compose build`.
# Theme, plugins and mu-plugins live in /opt/pw (outside the /var/www/html volume) and are synced into
# wp-content by docker/coolify/entrypoint.sh on every start. Persistent data: database and uploads only.

# 1. Theme assets: theme/build/, then the release whitelist copy (same files as the ZIP, #95).
FROM node:26-bookworm-slim AS assets
WORKDIR /src
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts --no-audit --no-fund
COPY . .
RUN NODE_ENV=production npm run build \
	&& node tools/release/build-zip.mjs --copy-to /out/theme

# 2. Plugins pinned in composer.lock (wpackagist, no dev: no Theme Check) → .wp/plugins/<slug>/.
FROM composer:2 AS plugins
WORKDIR /src
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --no-progress \
	&& rm -rf .wp/plugins/*/.git

# 3. Runtime.
FROM wordpress:7.1.5-php8.4-apache

LABEL org.opencontainers.image.title="pw-stage" \
	pw.image="stage"

ARG WP_CLI_VERSION=2.12.0
ARG WP_CLI_SHA512=be928f6b8ca1e8dfb9d2f4b75a13aa4aee0896f8a9a0a1c45cd5d2c98605e6172e6d014dda2e27f88c98befc16c040cbb2bd1bfa121510ea5cdf5f6a30fe8832

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

# hadolint ignore=DL3008
RUN apt-get update \
	&& apt-get install -y --no-install-recommends rsync \
	&& rm -rf /var/lib/apt/lists/* \
	&& curl -fsSL -o /usr/local/bin/wp \
		"https://github.com/wp-cli/wp-cli/releases/download/v${WP_CLI_VERSION}/wp-cli-${WP_CLI_VERSION}.phar" \
	&& echo "${WP_CLI_SHA512}  /usr/local/bin/wp" | sha512sum -c - \
	&& chmod +x /usr/local/bin/wp

COPY --from=assets --chown=www-data:www-data /out/theme/ /opt/pw/theme/
COPY --from=plugins --chown=www-data:www-data /src/.wp/plugins/ /opt/pw/plugins/
COPY --chown=www-data:www-data docker/coolify/mu-plugins/ /opt/pw/mu-plugins/
COPY docker/coolify/entrypoint.sh docker/coolify/db-ready.php /opt/pw/bin/

EXPOSE 80

HEALTHCHECK --interval=15s --timeout=5s --start-period=120s --retries=3 \
	CMD ["curl", "-fsS", "-o", "/dev/null", "http://localhost/wp-login.php"]

ENTRYPOINT ["/opt/pw/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
