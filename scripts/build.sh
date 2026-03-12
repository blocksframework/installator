#!/bin/bash

# Make script executable from any location by resolving its own directory
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &> /dev/null && pwd)"

# Execute build.php in the context of the script's directory
php "$SCRIPT_DIR/build.php"
