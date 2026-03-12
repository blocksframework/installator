<?php
namespace Blocks\Installator\Command;

class AddToolsCommand implements CommandInterface
{
    public function execute(array $args): int
    {
        if (count($args) < 1) {
            echo "Error: Target project path is required.\n";
            echo "Usage: blocksframework add-tools /path/to/project\n";
            return 1;
        }

        $projectPath = rtrim($args[0], '/');

        if (!is_dir($projectPath)) {
            echo "Error: Directory not found -> $projectPath\n";
            return 1;
        }

        echo "Adding tools to project at: $projectPath\n";

        // 1. Require php-cs-fixer using Composer
        echo "Installing friendsofphp/php-cs-fixer (^3.65) globally to the project...\n";
        $returnVar = 0;
        
        // Execute the composer command directly in the target directory
        $cmd = sprintf('composer require --dev friendsofphp/php-cs-fixer:^3.65 --working-dir=%s', escapeshellarg($projectPath));
        passthru($cmd, $returnVar);

        if ($returnVar !== 0) {
            echo "Error: Composer command failed.\n";
            return $returnVar;
        }

        // 2. Copy the tools configuration and scripts
        $toolsDir = dirname(__DIR__, 2) . '/assets/scripts';
        
        $filesToCopy = [
            'config/php-cs-fixer.php',
            'cs-check.sh',
            'cs-fix.sh',
        ];

        foreach ($filesToCopy as $file) {
            $sourcePath = $toolsDir . '/' . $file;
            $destPath = $projectPath . '/scripts/' . $file;
            $destDir = dirname($destPath);

            if (!is_dir($destDir)) {
                mkdir($destDir, 0777, true);
            }

            if (!file_exists($sourcePath)) {
                echo "Warning: Source file not found: $sourcePath\n";
                continue;
            }

            copy($sourcePath, $destPath);
            chmod($destPath, 0755); // Make executable scripts
            echo "Copied: $file to scripts/\n";
        }

        echo "\nTools successfully added to the project!\n";
        return 0;
    }
}
