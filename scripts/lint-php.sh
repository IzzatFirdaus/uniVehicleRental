#!/usr/bin/env bash
# scripts/lint-php.sh
# Run php -l across every PHP file in the project.
# Usage: bash scripts/lint-php.sh

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"

if ! command -v php >/dev/null 2>&1; then
  echo "ERROR: 'php' not found in PATH." >&2
  exit 1
fi

errors=0
while IFS= read -r -d '' file; do
  if ! output=$(php -l "$file" 2>&1); then
    echo "❌ $file"
    echo "$output"
    errors=$((errors + 1))
  fi
done < <(find "$ROOT" -type f -name "*.php" -not -path "*/vendor/*" -print0)

if [ "$errors" -eq 0 ]; then
  echo "✅ All PHP files passed syntax check."
else
  echo "$errors file(s) failed."
  exit 1
fi