#!/usr/bin/env bash

set -Eeuo pipefail

PROJECT_PATH="${1:-}"

if [[ -z "$PROJECT_PATH" || "$PROJECT_PATH" == "/" ]]; then
    echo "A safe Laravel project path is required."
    exit 1
fi

cd "$PROJECT_PATH"

if [[ ! -f artisan ]]; then
    echo "No artisan file found in $PROJECT_PATH."
    exit 1
fi

if [[ ! -f deploy.sh ]]; then
    echo "No deploy.sh file found in $PROJECT_PATH."
    exit 1
fi

# Use the same dependency, build, migration, permission and cache sequence.
# The main script retains maintenance mode on failure and propagates its exit code.
exec bash ./deploy.sh
