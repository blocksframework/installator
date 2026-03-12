<?php

$pharName = 'blocksframework.phar';
$targetDir = __DIR__ . '/../bin';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}
$pharFile = $targetDir . '/' . $pharName;
$baseDir = dirname(__DIR__);

// Ensure the phar.readonly setting is disabled in php.ini
if (ini_get('phar.readonly')) {
    echo "Error: Cannot build PHAR. You need to set 'phar.readonly = Off' in your php.ini.\n";
    exit(1);
}

// Clean up previous build
if (file_exists($pharFile)) {
    unlink($pharFile);
}

echo "Building $pharName...\n";

$phar = new Phar($pharFile);
$phar->startBuffering();

// Recursive function to gather files efficiently
function getFilesForPhar(string $dirPath, string $localPrefix, array &$visited, array &$filesList) {
    $real = realpath($dirPath);
    if ($real === false || isset($visited[$real])) return;
    $visited[$real] = true;

    $items = @scandir($dirPath);
    if ($items === false) return;

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $fullPath = $dirPath . '/' . $item;
        $localPath = ($localPrefix !== '' ? $localPrefix . '/' : '') . $item;

        if (is_dir($fullPath)) {
            getFilesForPhar($fullPath, $localPath, $visited, $filesList);
        } elseif (is_file($fullPath)) {
            $filesList[$localPath] = $fullPath;
        }
    }
}

// Define directories to explicitly add
$dirs = ['src', 'assets', 'vendor'];
$visited = [];
$filesList = [];
foreach ($dirs as $dir) {
    $path = $baseDir . '/' . $dir;
    if (is_dir($path)) {
        getFilesForPhar($path, $dir, $visited, $filesList);
    }
}

// Add files in batch (much faster than addFromString in a loop)
$phar->buildFromIterator(new ArrayIterator($filesList));

// Define the entry point for the executable
$defaultStub = $phar->createDefaultStub('src/main.php');

// Add a shebang to allow executing it directly on Unix-like systems
$stub = "#!/usr/bin/env php\n" . $defaultStub;
$phar->setStub($stub);
$phar->stopBuffering();

// Make the generated phar file executable
chmod($pharFile, 0755);

echo "Successfully built $pharFile\n";
