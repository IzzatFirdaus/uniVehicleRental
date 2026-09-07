#!/usr/bin/env bash
# scripts/setup-db.sh
# Initialize the database via schema.sql.
# Usage: bash scripts/setup-db.sh

set -euo pipefail

DB_NAME="${DB_NAME:-uitm_vehicle_rental}"
DB_USER="${DB_USER:-root}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SCHEMA="${SCRIPT_DIR}/../sql/schema.sql"

if [ ! -f "$SCHEMA" ]; then
  echo "ERROR: schema.sql not found at $SCHEMA" >&2
  exit 1
fi

echo "Importing $SCHEMA into MySQL database '$DB_NAME' as user '$DB_USER'..."
mysql -u "$DB_USER" < "$SCHEMA"

echo "✅ Database '$DB_NAME' initialized."