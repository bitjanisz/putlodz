#!/usr/bin/env bash
# Alternatywa bez Dockera: WP-CLI + lokalne PHP/MySQL (jak w Cloud Agent).
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${ROOT}"

HOST="${WP_HOST:-127.0.0.1}"
PORT="${WP_PORT:-8080}"
URL="http://${HOST}:${PORT}"
DB_NAME="${WP_DB_NAME:-wordpress}"
DB_USER="${WP_DB_USER:-wp}"
DB_PASS="${WP_DB_PASS:-wp_local_pass}"
DB_HOST="${WP_DB_HOST:-127.0.0.1}"

need() {
  command -v "$1" >/dev/null 2>&1 || {
    echo "Missing dependency: $1" >&2
    exit 1
  }
}

need php
need wp

if [[ ! -f "${ROOT}/wp-load.php" ]]; then
  echo "Downloading WordPress core (not committed to git)..."
  wp core download --locale=pl_PL --path="${ROOT}"
fi

if [[ ! -f "${ROOT}/wp-config.php" ]]; then
  wp config create \
    --path="${ROOT}" \
    --dbname="${DB_NAME}" \
    --dbuser="${DB_USER}" \
    --dbpass="${DB_PASS}" \
    --dbhost="${DB_HOST}" \
    --dbcharset=utf8mb4 \
    --dbcollate=utf8mb4_unicode_ci \
    --skip-check
fi

if ! wp core is-installed --path="${ROOT}" >/dev/null 2>&1; then
  wp core install \
    --path="${ROOT}" \
    --url="${URL}" \
    --title="putlodz.pl" \
    --admin_user="admin" \
    --admin_password="putlodz_admin_local" \
    --admin_email="admin@putlodz.pl" \
    --skip-email
  wp language core install pl_PL --activate --path="${ROOT}" || true
fi

wp theme activate putlodz --path="${ROOT}"
wp rewrite structure '/%postname%/' --hard --path="${ROOT}" || true

CONTACT_ID="$(wp post list --path="${ROOT}" --post_type=page --name=kontakt --field=ID 2>/dev/null || true)"
if [[ -z "${CONTACT_ID}" ]]; then
  wp post create --path="${ROOT}" \
    --post_type=page \
    --post_title='Kontakt' \
    --post_name='kontakt' \
    --post_status=publish \
    --post_content='<!-- wp:paragraph --><p>Formularz kontaktowy dodasz w kolejnym kroku.</p><!-- /wp:paragraph -->'
fi

SHOW_ON_FRONT="$(wp option get show_on_front --path="${ROOT}")"
if [[ "${SHOW_ON_FRONT}" != "page" ]]; then
  HOME_ID="$(wp post list --path="${ROOT}" --post_type=page --name=strona-glowna --field=ID 2>/dev/null || true)"
  if [[ -z "${HOME_ID}" ]]; then
    HOME_ID="$(wp post create --path="${ROOT}" \
      --post_type=page \
      --post_title='Strona główna' \
      --post_name='strona-glowna' \
      --post_status=publish \
      --porcelain)"
  fi
  wp option update show_on_front page --path="${ROOT}"
  wp option update page_on_front "${HOME_ID}" --path="${ROOT}"
fi

echo "Native setup done. Start with: ./scripts/start-wordpress.sh"
echo "  Site:  ${URL}"
echo "  Admin: ${URL}/wp-admin  (admin / putlodz_admin_local)"
