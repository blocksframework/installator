<?php

// Go up two directories from scripts/config to reach the backend root
$baseDir = dirname(__DIR__, 2);

$finder = PhpCsFixer\Finder::create()
    ->in([
        $baseDir . '/src',
        $baseDir . '/config',
        $baseDir . '/commands',
        $baseDir . '/routes',
    ])
    ->append([
        __FILE__,
    ])
;

return (new PhpCsFixer\Config())
    ->setRules([
        // Enforces the PSR-12 coding standard.
        // Example: Requires class, trait, and interface definitions to follow strict spacing and syntax.
        '@PSR12' => true,

        // Applies the comprehensive, highly-opinionated set of PHP CS Fixer rules.
        // Example: Standardizing array styles (short arrays), aligning PHPDoc tags, trimming whitespace.
        '@PhpCsFixer' => true,

        // Dictates where the opening brace should be placed for functions and classes.
        // Example: `class MyClass {` instead of placing `{` on the next line.
        'braces_position' => [
            'functions_opening_brace' => 'same_line',
            'classes_opening_brace' => 'same_line',
        ],

        // Puts continuation control structures (like else, elseif, catch) on the same line as the closing brace.
        // Example: `} else {` instead of placing `else` on the next line.
        'control_structure_continuation_position' => [
            'position' => 'same_line',
        ],

        // Controls spaces inside parentheses. Setting space to 'none' enforces zero spacing.
        // Example: `if ($a === $b)` instead of `if ( $a === $b )`
        'spaces_inside_parentheses' => [
            'space' => 'none',
        ],

        // Ensures there are no spaces around the parentheses of declare statements.
        // Example: `declare(strict_types=1);` instead of `declare ( strict_types=1 );`
        'declare_parentheses' => true,

        // Ensures there is no space between the function name and the opening parenthesis.
        // Example: `function myFunction()` instead of `function myFunction ()`
        'no_spaces_after_function_name' => true,
    ])
    ->setFinder($finder)
    ->setCacheFile($baseDir . '/cache/.php-cs-fixer.cache')
;
