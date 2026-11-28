#!/bin/sh
set -e

echo "=== 1. Optimizing Composer autoloader (no-dev) ==="
composer install --optimize-autoloader --no-dev --no-interaction

echo "=== 2. Building production frontend assets ==="
npm install
npm run build

echo "=== 3. Creating clean release.zip ==="
rm -f release.zip
zip -r release.zip . \
    -x "docker/*" \
    -x "docker-compose.yml" \
    -x "Dockerfile" \
    -x "app_blueprint/*" \
    -x "deploy_helpers/*" \
    -x "setup-local.sh" \
    -x "package-for-cpanel.sh" \
    -x "README.md" \
    -x "node_modules/*" \
    -x ".git/*" \
    -x ".env" \
    -x ".env.*" \
    -x "storage/logs/*.log"

echo "=== Done! Upload release.zip to /home/<cpanel_user>/timesheet_core/ ==="
