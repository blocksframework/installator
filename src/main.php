<?php
if (PHP_VERSION_ID < 80200) {
    echo "Error: This application requires PHP >= 8.2.\n";
    exit(1);
}

if (php_sapi_name() !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}

// Ensure the autoloader is available (adjust path depending on Phar setup vs direct execution)
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    echo "Warning: autoloader not found at $autoloadPath\n";
}

if ($argc < 2) {
    echo "Error: Command is required.\n";
    echo "Usage: blocksframework <command> [args...]\n\n";
    echo "Available commands:\n";
    echo "  new [project-name]     Initialize a new Blocks Framework project\n";
    echo "  add-tools [path]       Add dev tools (like php-cs-fixer) to an existing project\n";
    exit(1);
}

$commandName = $argv[1];
$commandArgs = array_slice($argv, 2);

$commands = [
    'new'       => \Blocks\Installator\Command\NewCommand::class,
    'add-tools' => \Blocks\Installator\Command\AddToolsCommand::class,
];

if (!isset($commands[$commandName])) {
    echo "Error: Unknown command '$commandName'.\n";
    exit(1);
}

$commandClass = $commands[$commandName];
$command = new $commandClass();
$exitCode = $command->execute($commandArgs);

exit($exitCode);
