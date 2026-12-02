#!/usr/bin/env bash
# Clone → Docker Compose → WordPress + motyw putlodz na localhost.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${ROOT}"

PORT="${WP_PORT:-8080}"
URL="http://127.0.0.1:${PORT}"

if ! command -v docker >/dev/null 2>&1; then
  echo "Docker is required. Install Docker Desktop / Engine, then re-run." >&2
  exit 1
fi

if ! docker compose version >/dev/null 2>&1; then
  echo "Docker Compose v2 is required (docker compose)." >&2
  exit 1
fi

echo "Starting WordPress stack on ${URL} ..."
WP_PORT="${PORT}" docker compose up -d db wordpress

echo "Waiting for WordPress..."
for _ in $(seq 1 60); do
  if curl -fsS "${URL}" >/dev/null 2>&1; then
    break
  fi
  sleep 2
done

run_wp() {
  WP_PORT="${PORT}" docker compose run --rm wpcli "$@"
}

if ! run_wp core is-installed >/dev/null 2>&1; then
  echo "Installing WordPress..."
  run_wp core install \
    --url="${URL}" \
    --title="putlodz.pl" \
    --admin_user="admin" \
    --admin_password="putlodz_admin_local" \
    --admin_email="admin@putlodz.pl" \
    --skip-email
  run_wp language core install pl_PL --activate || true
fi

run_wp option update home "${URL}"
run_wp option update siteurl "${URL}"
run_wp theme activate putlodz
run_wp rewrite structure '/%postname%/' --hard || true

# Ensure a Contact page exists for the hero CTA (content editable in admin).
CONTACT_ID="$(run_wp post list --post_type=page --name=kontakt --field=ID 2>/dev/null || true)"
if [[ -z "${CONTACT_ID}" ]]; then
  run_wp post create \
    --post_type=page \
    --post_title='Kontakt' \
    --post_name='kontakt' \
    --post_status=publish \
    --post_content='<!-- wp:paragraph --><p>Formularz kontaktowy dodasz w kolejnym kroku (np. wtyczka lub własny widok).</p><!-- /wp:paragraph -->'
fi

SHOW_ON_FRONT="$(run_wp option get show_on_front)"
if [[ "${SHOW_ON_FRONT}" != "page" ]]; then
  # Prefer front-page.php via a static front page if one exists titled putlodz / home.
  HOME_ID="$(run_wp post list --post_type=page --name=strona-glowna --field=ID 2>/dev/null || true)"
  if [[ -z "${HOME_ID}" ]]; then
    HOME_ID="$(run_wp post create \
      --post_type=page \
      --post_title='Strona główna' \
      --post_name='strona-glowna' \
      --post_status=publish \
      --porcelain)"
  fi
  run_wp option update show_on_front page
  run_wp option update page_on_front "${HOME_ID}"
fi

echo
echo "Ready."
echo "  Site:  ${URL}"
echo "  Admin: ${URL}/wp-admin  (admin / putlodz_admin_local)"
echo "  Theme: putlodz (views in wp-content/themes/putlodz)"
echo
echo "Stop:    docker compose down"
echo "Reset:   docker compose down -v"
