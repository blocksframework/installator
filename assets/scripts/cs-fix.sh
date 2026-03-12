#!/bin/bash

# Make script executable from any location by resolving its own directory
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &> /dev/null && pwd)"
BASE_DIR="$(dirname "$SCRIPT_DIR")"

# Execute php-cs-fixer to actually apply the formatting changes
"$BASE_DIR/vendor/bin/php-cs-fixer" fix --config="$SCRIPT_DIR/config/php-cs-fixer.php"
