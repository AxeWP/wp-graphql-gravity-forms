#!/usr/bin/env bash
#
# Runs the setup script inside a wp-env environment.
#
# Usage: bash tests/_env/after-start.sh <npm-script>
#   <npm-script> The npm script that runs wp-env for the environment (`wp-env` or `wp-env:test`).

set -e

WP_ENV_SCRIPT="${1:-wp-env}"
PLUGIN_NAME="$(basename "$(pwd)")"

npm run "${WP_ENV_SCRIPT}" -- run cli --env-cwd="wp-content/plugins/${PLUGIN_NAME}" -- bash tests/_env/setup.sh
