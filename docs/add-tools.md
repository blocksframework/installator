# Command: `add-tools`

The `add-tools` command injects essential developer tools and formatting scripts into an existing Blocks Framework project to ensure coding standards and a unified development workflow.

## Usage

```bash
blocksframework add-tools [path]
```

## Arguments

* `[path]`: The path to the existing Blocks Framework project.

## Description

When executed, the `add-tools` command performs the following actions:
1. **Require Dependencies:** Uses Composer to install `friendsofphp/php-cs-fixer` (version `^3.65`) as a `--dev` requirement inside the target project.
2. **Setup Code Formatting:** Copies pre-configured standard code style tools and scripts to a new `scripts/` directory in the target project, including:
   - `scripts/config/php-cs-fixer.php` (Configuration for PHP CS Fixer)
   - `scripts/cs-check.sh` (Dry-run code style check script)
   - `scripts/cs-fix.sh` (Auto-fix code style script)

Permissions for bash scripts are automatically configured to be executable out-of-the-box.
