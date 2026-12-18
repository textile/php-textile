<?php

/**
 * Textile - A Humane Web Text Generator.
 *
 * @link https://github.com/textile/php-textile
 */

ini_set('memory_limit', '512M');

require dirname(dirname(__DIR__)) . '/src/Netcarver/Textile/DataBag.php';
require dirname(dirname(__DIR__)) . '/src/Netcarver/Textile/Tag.php';
require dirname(dirname(__DIR__)) . '/src/Netcarver/Textile/Parser.php';

$options = getopt('h', array(
    'help',
    'size:',
));

$help = isset($options['h']) || isset($options['help']);
$size = isset($options['size']) ? (int) $options['size'] : 1;

if ($help) {
    echo <<<EOT
Run zero-dependency smoke test.

Usage:
  $ zero-dependency [options]

Options:

  -h, --help     Print this message
      --size     Multiply Textile input size
EOT;

    exit(0);
}

$shouldGenerate = !file_exists(__DIR__ . '/expect.html');
$input = file_get_contents(__DIR__ . '/input.textile');

if ($shouldGenerate) {
    echo "No expect.html found, generating...\n";
    $expect = '';
} else {
    echo "Running zero-dependency smoke test...\n";
    $expect = file_get_contents(__DIR__ . '/expect.html');
}

$input = str_repeat(
    trim($input) . "\n\n",
    $size
);

$expect = str_repeat(
    trim($expect) . "\n\n",
    $size
);

$startRunAt = microtime(true);
$parser = new \Netcarver\Textile\Parser(\Netcarver\Textile\Parser::DOCTYPE_HTML5);
$result = $parser->parse($input);
$endRunAt = microtime(true);

if ($shouldGenerate) {
    file_put_contents(__DIR__ . '/expect.html', $result);
    echo "Generated. Run again to execute smoke test.\n";
    exit(1);
}

$memoryUsage = number_format(memory_get_peak_usage(true) / 1024 / 1024, 6);
$inputSize = number_format(strlen($input) / 1024 / 1024, 6);
$runtime = number_format($endRunAt - $startRunAt, 6);
$version = phpversion();

// Remove dynamic ID fragments from the result.
$expect = preg_replace('/ (id|href)="#?((fn|note)[a-z0-9\-]+)?"/i', '', $expect);
$result = preg_replace('/ (id|href)="#?((fn|note)[a-z0-9\-]+)?"/i', '', $result);

echo "PHP version: $version\n";
echo "Input document size: $inputSize MB\n";
echo "Peak memory usage: $memoryUsage MB\n";
echo "Runtime: $runtime seconds\n";

if (trim($result) !== trim($expect)) {
    echo "Smoke test: Result does not match the expected.\n";
    exit(1);
}

echo "Smoke test: OK\n";
