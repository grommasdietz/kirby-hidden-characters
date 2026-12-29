<?php

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    ->name('*.php')
    ->exclude([
        '.git',
        '.github',
        '.husky',
        '.phpunit.cache',
        'kirby',
        'node_modules',
        'vendor',
    ])
    ->notPath('#^playground/(?:vendor|kirby|content|media)(?:/|$)#')
    ->notPath('#^playground/site/(?:plugins|cache|accounts|logs|sessions|templates|config)(?:/|$)#');

// The rules of Kirby, but with 4 spaces and methods in the order that is easiest to read
$config = Kirby\PhpCs\Config::create(risky: false);

return $config
    ->setRules([...$config->getRules(), 'ordered_class_elements' => false])
    ->setIndent('    ')
    ->setCacheFile(__DIR__ . '/vendor/.php-cs-fixer.cache')
    ->setFinder($finder);
