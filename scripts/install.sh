#!/bin/bash

# Get the directory where this script is located
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

# --- Create symlinks ---
# Instead of /usr/local/bin/ (which requires sudo), we use ~/.local/bin/
# which is the standard directory for user-specific binaries and does not require root.
BIN_DIR="$HOME/.local/bin"
mkdir -p "$BIN_DIR"

# Remove existing symlinks if they exist
echo "Removing existing symlinks..."
rm -f "$BIN_DIR/blocksframework"

# Create new symlinks
echo "Creating new symlinks..."
ln -s "$SCRIPT_DIR/../bin/blocksframework.phar" "$BIN_DIR/blocksframework"

echo "Installation complete. Script is now available for your user via $BIN_DIR."
