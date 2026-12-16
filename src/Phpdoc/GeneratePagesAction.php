<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generate pages action.
 */
readonly final class GeneratePagesAction
{
    public function __construct(
        private FormatDescriptionAction $formatDescriptionAction,
        private SanitizeFilePathAction $sanitizeFilePathAction,
        private Filesystem $filesystem,
        private BuildPageHeaderAction $buildPageHeaderAction,
    ) {
    }

    /**
     * Generates API documentation pages from PHPDoc structure file.
     */
    public function execute(
        string $filename,
        string $outputDirectory
    ): void {
        if (!$outputDirectory) {
            throw new \InvalidArgumentException('Output directory cannot be empty.');
        }

        $document = new SimpleXMLElement($filename, 0, true);

        $this->filesystem->remove($outputDirectory);
        $this->filesystem->mkdir($outputDirectory);

        foreach ($document->xpath('file/class|file/interface') as $class) {
            $this->processClassNode(
                $document,
                $class,
                $outputDirectory
            );
        }
    }

    /**
     * Process class nodes.
     *
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param string $outputDirectory
     *
     * @return void
     */
    private function processClassNode(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        string $outputDirectory
    ): void {
        $canGenerate = false;

        foreach ($class->xpath('method') as $method) {
            if ($this->isAllowedNode($method)) {
                $this->processMethodNode(
                    $document,
                    $class,
                    $method,
                    [
                        'type' => 'method',
                    ],
                    $outputDirectory
                );

                $canGenerate = true;
            }
        }

        foreach ($class->xpath('constant') as $constant) {
            if ($this->isAllowedNode($constant)) {
                $this->processMethodNode(
                    $document,
                    $class,
                    $constant,
                    [
                        'type' => 'constant',
                    ],
                    $outputDirectory
                );

                $canGenerate = true;
            }
        }

        if ($canGenerate) {
            $this->generateClassPage(
                $document,
                $class,
                [
                    'type' => 'class',
                ],
                $outputDirectory
            );
        }
    }

    /**
     * Generates class page.
     *
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param array $header
     * @param string $outputDirectory
     *
     * @return void
     */
    private function generateClassPage(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        array $header,
        string $outputDirectory
    ): void {
        $longDescription = $this->formatDescriptionAction->execute(
            $document,
            (string) $class->docblock->{'long-description'}
        );

        $result = [
            $this->buildPageHeaderAction->execute([
                'title' => (string) $class->name,
                'name' => (string) $class->name,
                'full_name' => (string) $class->full_name,
                'parent' => (string) $class['namespace'],
                'description' => (string) $class->docblock->description,
                ...$header,
                ...$this->getNodeLinks($class),
            ]),
        ];

        if ($longDescription) {
            $result[] = $longDescription;
        }

        $path = $this->getNodePagePath($class);

        if ($path) {
            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                \implode("\n\n", $result) . "\n"
            );
        }
    }

    /**
     * Process method nodes.
     *
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param SimpleXMLElement $method
     * @param array $header
     * @param string $outputDirectory
     *
     * @return void
     */
    private function processMethodNode(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        SimpleXMLElement $method,
        array $header,
        string $outputDirectory
    ): void {
        if (!$this->isAllowedNode($method)) {
            return;
        }

        $arguments = $this->getMethodArguments($method);
        $return = $this->getMethodReturn($method);

        $longDescription = $this->formatDescriptionAction->execute(
            $document,
            (string) $method->docblock->{'long-description'}
        );

        $result = [
            $this->buildPageHeaderAction->execute([
                'title' => \sprintf('%s::%s', $class->name, $method->name),
                'name' => (string) $method->name,
                'full_name' => (string) $method->full_name,
                'parent' => (string) $class->full_name,
                'description' => (string) $method->docblock->description,
                'return' => $return ?: null,
                'signature' => $this->getMethodSignature($class, $method, $arguments, $return['types'] ?? []),
                'tags' => $this->getTags($method),
                'arguments' => $arguments,
                'api' => !!$method->xpath('docblock/tag[@name="api"]'),
                'deprecated' => !!$method->xpath('docblock/tag[@name="deprecated"]')
                    || !!$class->xpath('docblock/tag[@name="deprecated"]'),
                ...$header,
                ...$this->getNodeLinks($method),
            ]),
        ];

        if ($longDescription) {
            $result[] = $longDescription;
        }

        $path = $this->getNodePagePath($method);

        if ($path) {
            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                implode("\n\n", $result) . "\n"
            );
        }
    }

    /**
     * Gets node page path.
     *
     * @param SimpleXMLElement $node
     *
     * @return string|null
     */
    private function getNodePagePath(SimpleXMLElement $node): ?string
    {
        $name = (string) $node->full_name;

        if ($name) {
            $name = $this->sanitizeFilePathAction->execute(
                \trim(
                    \str_replace(['\\', '::'], '/', $name),
                    '/'
                )
            );

            if ($name) {
                return \sprintf('%s.textile', $name);
            }
        }

        return null;
    }

    /**
     * Checks whether the node can be included in the documentation.
     *
     * @param SimpleXMLElement $node
     *
     * @return bool
     */
    private function isAllowedNode(SimpleXMLElement $node): bool
    {
        return !!$node->xpath('docblock/tag[@name="api"]');
    }

    /**
     * @param SimpleXMLElement $node
     *
     * @return array
     */
    private function getTags(SimpleXMLElement $node): array
    {
        $tags = $node->xpath('docblock/tag[@name="deprecated"]|docblock/tag[@name="since"]');

        return \array_values(\array_map(static function ($tag) {
            return [
                'name' => (string) $tag['name'],
                'version' => (string) $tag['version'],
                'description' => (string) $tag['description'],
            ];
        }, $tags));
    }

    /**
     * @param SimpleXMLElement $method
     *
     * @return array
     */
    private function getMethodArguments(SimpleXMLElement $method): array
    {
        $results = [];
        $descriptions = [];
        $types = [];

        foreach ($method->xpath('docblock/tag[@name="param"]') as $param) {
            $name = (string) ($param['variable'] ?? '');

            if ($name) {
                $descriptions[$name] = (string) ($param['description'] ?? '');
                $types[$name] = (string) ($param['type'] ?? '');
            }
        }

        foreach ($method->argument as $argument) {
            $name = (string) $argument->name;
            $default = (string) $argument->default;

            if ($name) {
                $results[] = [
                    'name' => $name,
                    'type' => (string) ($types[$name] ?? $argument->type),
                    'default' => $default === '' ? null : $default,
                    'description' => (string) ($descriptions[$name] ?? $argument->description),
                ];
            }
        }

        return $results;
    }

    /**
     * @param SimpleXMLElement $method
     * @param string $type
     *
     * @return string
     */
    private function normalizeReturnType(
        SimpleXMLElement $method,
        string $type
    ): string {
        $type = \trim($type);
        $fullName = (string) $method->full_name;

        if (\str_starts_with($fullName, \sprintf('%s::', $type))) {
            return 'self';
        }

        return $type;
    }

    /**
     * @param SimpleXMLElement $method
     *
     * @return array
     */
    private function getMethodReturn(SimpleXMLElement $method): array
    {
        $return = $method->xpath('docblock/tag[@name="return"]');
        $name = $method->getName();

        if (\count($return)) {
            $types = (string) $return[0]['type'];
            $description = (string) $return[0]['description'];

            if ($types !== '') {
                $types = \array_map(
                    fn($type) => $this->normalizeReturnType($method, $type),
                    \explode('|', $types)
                );
            }

            return [
                'description' => $description,
                'types' => $types,
            ];
        }

        if ($name === 'constant') {
            return [
                'description' => '',
                'types' => [(string) $method->value],
            ];
        }

        return [];
    }

    /**
     * @param SimpleXMLElement $class
     * @param SimpleXMLElement $method
     * @param array $arguments
     * @param string[] $return
     *
     * @return string|null
     */
    private function getMethodSignature(
        SimpleXMLElement $class,
        SimpleXMLElement $method,
        array $arguments,
        array $return
    ): ?string {
        $name = $method->getName();

        if ($name === 'constant') {
            return \sprintf(
                '%s const %s = %s',
                $method['visibility'] ?? 'public',
                $method->full_name,
                $method->value
            );
        }

        if ($name === 'method') {
            $params = [];

            foreach ($arguments as $argument) {
                if (isset($argument['default'])) {
                    $params[] = \sprintf(
                        '[%s %s = %s]',
                        $argument['type'],
                        $argument['name'],
                        $argument['default']
                    );
                } else {
                    $params[] = \sprintf(
                        '%s %s',
                        $argument['type'],
                        $argument['name'],
                    );
                }
            }

            if (\count($params) > 1) {
                $params = "\n  " . \implode("\n  ", $params) . "\n";
            } else {
                $params = \implode(', ', $params);
            }

            if ($return) {
                return \sprintf(
                    '%s %s::%s(%s): %s',
                    $method['visibility'] ?? 'public',
                    $class->full_name,
                    $method->name,
                    $params,
                    \implode('|', $return)
                );
            }

            return \sprintf(
                '%s %s::%s(%s)',
                $method['visibility'] ?? 'public',
                $class->full_name,
                $method->name,
                $params
            );
        }

        return null;
    }

    /**
     * @param SimpleXMLElement $node
     *
     * @return array
     */
    private function getNodeLinks(SimpleXMLElement $node): array
    {
        $see = [];
        $header = [];

        foreach ($node->xpath('docblock/tag[@name="see"]') as $tag) {
            $see[] = (string) ($tag['link'] ?? '');
        }

        if ($see) {
            $header['see'] = $see;
        }

        return $header;
    }
}
