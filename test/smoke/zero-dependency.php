<?php

/**
 * Textile - A Humane Web Text Generator.
 *
 * @link https://github.com/textile/php-textile
 */

require dirname(dirname(__DIR__)) . '/src/Netcarver/Textile/DataBag.php';
require dirname(dirname(__DIR__)) . '/src/Netcarver/Textile/Tag.php';
require dirname(dirname(__DIR__)) . '/src/Netcarver/Textile/Parser.php';

$input = file_get_contents(__DIR__ . '/input.textile');
$expect = file_get_contents(__DIR__ . '/expect.html');

$parser = new \Netcarver\Textile\Parser(\Netcarver\Textile\Parser::DOCTYPE_HTML5);
$result = $parser->parse($input);
$result = preg_replace('/(fn|note)[a-z0-9\-]+/i', '', $result);

if (trim($result) !== trim($expect)) {
    echo "Smoke test: Result does not match the expected.\n";
    exit(1);
}

echo "Smoke test: OK\n";
