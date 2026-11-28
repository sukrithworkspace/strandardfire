#!/usr/bin/env bash
# Local preview: starts MariaDB, imports the schema on first run, then serves the PHP site.
set -euo pipefail

APP_DIR="$(cd "$(dirname "$0")/standard-fireworks-fixed/standard-fireworks" && pwd)"
DATA_DIR="${MARIADB_DATA_DIR:-/tmp/mariadb-data}"
SOCKET="/tmp/mariadb.sock"
PORT="${PORT:-8080}"

if ! command -v php >/dev/null || ! command -v mariadbd >/dev/null; then
  sudo dnf install -y php-cli php-mysqlnd php-pdo php-mbstring mariadb105-server
fi

if [ ! -d "$DATA_DIR/mysql" ]; then
  mkdir -p "$DATA_DIR"
  mariadb-install-db --datadir="$DATA_DIR" --auth-root-authentication-method=normal --user="$(whoami)" >/dev/null
fi

if ! mariadb-admin --socket="$SOCKET" -uroot ping >/dev/null 2>&1; then
  mariadbd --datadir="$DATA_DIR" --socket="$SOCKET" --port=3306 --bind-address=127.0.0.1 \
    --user="$(whoami)" >/tmp/mariadb.log 2>&1 &
  for _ in $(seq 1 30); do
    mariadb-admin --socket="$SOCKET" -uroot ping >/dev/null 2>&1 && break
    sleep 1
  done
fi

if ! mariadb --socket="$SOCKET" -uroot -e "USE standard_fireworks; SELECT 1 FROM orders LIMIT 1" >/dev/null 2>&1; then
  mariadb --socket="$SOCKET" -uroot < "$APP_DIR/database/standard_fireworks.sql"
  mariadb --socket="$SOCKET" -uroot standard_fireworks < "$APP_DIR/database/upgrade-orders.sql"
fi

cd "$APP_DIR"
exec php -S 0.0.0.0:"$PORT" -t "$APP_DIR"
