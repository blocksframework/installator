#!/bin/bash

# Make script executable from any location by resolving its own directory
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &> /dev/null && pwd)"
BASE_DIR="$(dirname "$SCRIPT_DIR")"

# Execute php-cs-fixer to check only (dry-run and output diffs)
"$BASE_DIR/vendor/bin/php-cs-fixer" fix --config="$SCRIPT_DIR/config/php-cs-fixer.php" --dry-run --diff
