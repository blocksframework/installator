# Command: `new`

The `new` command initializes a fresh Blocks Framework project.

## Usage

```bash
blocksframework new [project-name]
```

## Arguments

* `[project-name]`: The name of the directory where the project will be created.

## Description

When executed, the `new` command performs the following actions:
1. **Creates a Project Shell:** It makes a new folder for your project.
2. **Setup composer.json:** Generates a baseline `composer.json` file inside the project, dynamically setting the project name.
3. **Installs Startup Module:** Uses Composer to require the `blocksframework/startup` module (`dev-master`) via symlink.
4. **Scaffolds Binaries:** Sets up the `bin/console` wrapper via Composer `post-install-cmd` hooks so you can run framework console commands out of the box.
