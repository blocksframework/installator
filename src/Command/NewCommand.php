<?php
namespace Blocks\Installator\Command;

use Blocks\System\Template;

class NewCommand implements CommandInterface
{
    public function execute(array $args): int
    {
        if (count($args) < 1) {
            echo "Error: Project name is required.\n";
            echo "Usage: blocksframework new [project-name]\n";
            return 1;
        }

        $projectName = $args[0];

        echo "Initializing new Blocks Framework project: $projectName\n";

        if (!is_dir($projectName)) {
            if (!mkdir($projectName, 0777, true)) {
                echo "Error: Could not create directory $projectName\n";
                return 1;
            }
        }

        chdir($projectName);

        echo "Setting up composer.json...\n";

        // Inside a PHAR archive, __DIR__ corresponds to the directory of the file within the archive
        // Here __DIR__ is installator/src/Command
        $templatePath = dirname(__DIR__, 2) . '/assets/templates/composer.json';

        if (!file_exists($templatePath)) {
            echo "Error: composer.json template not found inside PHAR at $templatePath\n";
            return 1;
        }

        try {
            $template = new Template($templatePath);
            // Composer requires project names to be lowercase
            $composerJson = $template->render(['projectName' => strtolower($projectName)]);
            file_put_contents('composer.json', $composerJson);
        } catch (\Exception $e) {
            echo "Error rendering template: " . $e->getMessage() . "\n";
            return 1;
        }

        echo "Installing blocksframework/startup module via symlink...\n";

        // Execute the composer command
        $returnVar = 0;
        passthru('composer require blocksframework/startup:dev-master', $returnVar);

        if ($returnVar !== 0) {
            echo "Error: Composer command failed.\n";
            return $returnVar;
        }

        echo "\nProject $projectName successfully created!\n";
        echo "   - Symlinks established.\n";
        echo "   - The bin/console wrapper has been generated via composer hooks.\n\n";
        echo "You can now drop into your project directory:\n";
        echo "cd $projectName\n";

        return 0;
    }
}
