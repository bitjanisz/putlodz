#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
HOST="${WP_HOST:-127.0.0.1}"
PORT="${WP_PORT:-8080}"
PID_FILE="${ROOT}/.wp-local/php-server.pid"
LOG_FILE="${ROOT}/.wp-local/php-server.log"

mkdir -p "${ROOT}/.wp-local"

ensure_mariadb() {
  if mysqladmin --protocol=tcp --host=127.0.0.1 ping &>/dev/null; then
    return 0
  fi
  if mysqladmin ping &>/dev/null; then
    return 0
  fi

  echo "Starting MariaDB..."
  sudo mkdir -p /var/run/mysqld /run/mysqld
  sudo chown mysql:mysql /var/run/mysqld
  if [[ ! -S /var/run/mysqld/mysqld.sock ]]; then
    sudo mysqld \
      --user=mysql \
      --datadir=/var/lib/mysql \
      --pid-file=/var/run/mysqld/mysqld.pid \
      --socket=/var/run/mysqld/mysqld.sock \
      --bind-address=127.0.0.1 \
      --port=3306 \
      >/tmp/mysqld-start.log 2>&1 &
    for _ in $(seq 1 30); do
      if mysqladmin --protocol=tcp --host=127.0.0.1 ping &>/dev/null; then
        break
      fi
      sleep 0.5
    done
  fi
  sudo ln -sfn /var/run/mysqld/mysqld.sock /run/mysqld/mysqld.sock || true
  mysqladmin --protocol=tcp --host=127.0.0.1 ping &>/dev/null
}

if [[ -f "${PID_FILE}" ]] && kill -0 "$(cat "${PID_FILE}")" 2>/dev/null; then
  echo "WordPress already running (PID $(cat "${PID_FILE}")) at http://${HOST}:${PORT}"
  exit 0
fi

ensure_mariadb

cd "${ROOT}"
# Built-in server with WordPress-friendly router for permalinks
nohup php -S "${HOST}:${PORT}" -t "${ROOT}" >/dev/null 2>"${LOG_FILE}" &
echo $! > "${PID_FILE}"
sleep 0.5

if ! kill -0 "$(cat "${PID_FILE}")" 2>/dev/null; then
  echo "Failed to start PHP server. See ${LOG_FILE}" >&2
  exit 1
fi

echo "WordPress running at http://${HOST}:${PORT}"
echo "Admin:           http://${HOST}:${PORT}/wp-admin"
echo "PID:             $(cat "${PID_FILE}")"
echo "Log:             ${LOG_FILE}"
