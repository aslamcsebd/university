#!/usr/bin/env bash

set -Eeuo pipefail
cd -- "$(dirname -- "${BASH_SOURCE[0]}")"

DEPLOY_MAINTENANCE_ACTIVE=0
deployment_failed() {
    local line=$1 status=$2
    echo "Deployment failed at line $line. Check the error above before retrying." >&2
    if [[ "$DEPLOY_MAINTENANCE_ACTIVE" == "1" ]]; then
        echo "Maintenance mode remains enabled; fix the error and rerun the deployment command." >&2
    fi
    exit "$status"
}
trap 'deployment_failed "$LINENO" "$?"' ERR

# Copy this file to the Laravel project root and run: bash ./deploy.sh
# Live deployments are the default. For local setup use DEPLOY_MODE=development.
DEPLOY_MODE="${DEPLOY_MODE:-production}"
case "$DEPLOY_MODE" in
    production)
        DEPLOY_CACHE="${DEPLOY_CACHE:-1}"
        DEPLOY_MAINTENANCE="${DEPLOY_MAINTENANCE:-1}"
        DEPLOY_NO_DEV="${DEPLOY_NO_DEV:-1}"
        DEPLOY_BOOTSTRAP="${DEPLOY_BOOTSTRAP:-0}"
        ;;
    development)
        DEPLOY_CACHE="${DEPLOY_CACHE:-0}"
        DEPLOY_MAINTENANCE="${DEPLOY_MAINTENANCE:-0}"
        DEPLOY_NO_DEV="${DEPLOY_NO_DEV:-0}"
        DEPLOY_BOOTSTRAP="${DEPLOY_BOOTSTRAP:-1}"
        ;;
    *)
        echo "DEPLOY_MODE must be production or development." >&2
        exit 1
        ;;
esac
for deploy_flag in DEPLOY_CACHE DEPLOY_MAINTENANCE DEPLOY_NO_DEV DEPLOY_BOOTSTRAP; do
    if [[ "${!deploy_flag}" != "0" && "${!deploy_flag}" != "1" ]]; then
        echo "$deploy_flag must be 0 or 1." >&2
        exit 1
    fi
done

node_version_check() {
    node -e '
    const [major, minor] = process.versions.node.split(".").map(Number);
    if (!((major === 20 && minor >= 19) || (major === 22 && minor >= 12) || major > 22)) {
        console.error("Vite 8 requires Node.js 20 (20.19+) or Node.js 22.12 or newer.");
        process.exit(1);
    }
    '
}

if { ! command -v node >/dev/null 2>&1 || ! command -v npm >/dev/null 2>&1 \
    || ! node_version_check >/dev/null 2>&1; } \
    && [[ -x /opt/alt/alt-nodejs22/root/usr/bin/node ]]; then
    export PATH="/opt/alt/alt-nodejs22/root/usr/bin:$PATH"
fi

for required_command in php composer node npm; do
    if ! command -v "$required_command" >/dev/null 2>&1; then
        echo "Required deployment command is missing: $required_command" >&2
        exit 1
    fi
done

if [[ ! -f .env && "$DEPLOY_BOOTSTRAP" == "0" ]]; then
    echo "Configure the server's .env before deploying. Existing live settings must be preserved." >&2
    exit 1
fi

for required_file in artisan composer.lock package-lock.json; do
    if [[ ! -f "$required_file" ]]; then
        echo "Required deployment file is missing: $required_file" >&2
        exit 1
    fi
done

if [[ -e public/storage && ! -L public/storage ]]; then
    echo "public/storage already exists and is not a symlink." >&2
    exit 1
fi

PROJECT_PHP="$(php -r 'echo PHP_BINARY;')"
PROJECT_COMPOSER="$(command -v composer)"
"$PROJECT_PHP" -r '
if (PHP_VERSION_ID < 80300) {
    fwrite(STDERR, "Laravel requires PHP 8.3 or newer.\n");
    exit(1);
}
'
node_version_check

echo "[1/11] Prepare environment and storage"
if [[ ! -f .env ]]; then
    cp .env.example .env
    chmod 600 .env
fi
mkdir -p bootstrap/cache storage/app/public storage/framework/cache/data \
    storage/framework/sessions storage/framework/views storage/logs
chmod -R ug+rwX bootstrap/cache storage

if [[ "$DEPLOY_MAINTENANCE" == "1" && -f vendor/autoload.php ]]; then
    "$PROJECT_PHP" artisan down --retry=60 --no-interaction
    DEPLOY_MAINTENANCE_ACTIVE=1
fi

echo "[2/11] Sync backend dependencies"
COMPOSER_INSTALL_ARGS=(install --no-interaction --prefer-dist --optimize-autoloader)
if [[ "$DEPLOY_NO_DEV" == "1" ]]; then
    COMPOSER_INSTALL_ARGS+=(--no-dev)
fi
"$PROJECT_PHP" "$PROJECT_COMPOSER" "${COMPOSER_INSTALL_ARGS[@]}"
if [[ "$DEPLOY_MAINTENANCE" == "1" && "$DEPLOY_MAINTENANCE_ACTIVE" == "0" ]]; then
    "$PROJECT_PHP" artisan down --retry=60 --no-interaction
    DEPLOY_MAINTENANCE_ACTIVE=1
fi

echo "[3/11] Sync frontend dependencies"
npm ci --include=dev --ignore-scripts --no-audit --no-fund

echo "[4/11] Build frontend assets"
npm run build
rm -f public/hot

echo "[5/11] Clear bootstrap caches and verify the application key"
# Clear routes before migrations: permission migrations inspect named routes.
# The database-backed application cache is cleared only after its table exists.
"$PROJECT_PHP" artisan config:clear --no-interaction
"$PROJECT_PHP" artisan route:clear --no-interaction
"$PROJECT_PHP" artisan event:clear --no-interaction
"$PROJECT_PHP" artisan view:clear --no-interaction
"$PROJECT_PHP" artisan clear-compiled --no-interaction
"$PROJECT_PHP" -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
if (! config("app.key")) {
    if ($argv[1] !== "1") {
        fwrite(STDERR, "APP_KEY is missing. Restore the server application key before deploying.\n");
        exit(1);
    }
    $status = $kernel->call("key:generate", ["--force" => true, "--no-interaction" => true]);
    echo $kernel->output();
    exit($status);
}
' "$DEPLOY_BOOTSTRAP"

echo "[6/11] Sync database migrations"
"$PROJECT_PHP" artisan migrate --force --no-interaction

echo "[7/11] Initial data setup"
if [[ "$DEPLOY_BOOTSTRAP" == "1" ]]; then
    "$PROJECT_PHP" -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
if (! App\Models\User::query()->exists()) {
    $status = $kernel->call("db:seed", ["--force" => true, "--no-interaction" => true]);
    echo $kernel->output();
    exit($status);
}
'
else
    echo "Initial data seeding skipped for this deployment."
fi

echo "[8/11] Sync the permission catalog without changing existing grants"
"$PROJECT_PHP" artisan permissions:sync --no-interaction

echo "[9/11] Refresh application caches"
"$PROJECT_PHP" artisan cache:clear --no-interaction
if [[ "$DEPLOY_CACHE" == "1" ]]; then
    "$PROJECT_PHP" artisan config:cache --no-interaction
    "$PROJECT_PHP" artisan route:cache --no-interaction
    "$PROJECT_PHP" artisan event:cache --no-interaction
    "$PROJECT_PHP" artisan view:cache --no-interaction
fi

echo "[10/11] Link public storage"
"$PROJECT_PHP" artisan storage:link --force --no-interaction

echo "[11/11] Restart queue workers after their current job"
"$PROJECT_PHP" artisan queue:restart --no-interaction

if [[ "$DEPLOY_MAINTENANCE_ACTIVE" == "1" ]]; then
    "$PROJECT_PHP" artisan up --no-interaction
    DEPLOY_MAINTENANCE_ACTIVE=0
fi

echo "System sync completed."
