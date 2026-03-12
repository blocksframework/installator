<?php
$baseDir = dirname(__DIR__);
$dirs = ['src', 'assets', 'vendor'];
$count = 0;
foreach ($dirs as $dir) {
    if (is_dir($baseDir . '/' . $dir)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($baseDir . '/' . $dir, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            $count++;
            if ($count % 1000 === 0) {
                echo "Count: $count - " . $file->getPathname() . "\n";
            }
        }
    }
}
echo "Total: $count\n";
