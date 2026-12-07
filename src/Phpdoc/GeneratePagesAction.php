<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

use Netcarver\Textile\Website\Phpdoc\Data\MethodArgument;
use Netcarver\Textile\Website\Phpdoc\Data\MethodArgumentFactory;
use Netcarver\Textile\Website\Sculpin\SiteConfigurationFactory;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generate pages action.
 */
readonly final class GeneratePagesAction
{
    public function __construct(
        private FormatDescriptionAction $formatDescriptionAction,
        private MethodArgumentFactory $methodArgumentFactory,
        private SanitizeFilePathAction $sanitizeFilePathAction,
        private Filesystem $filesystem,
        private SiteConfigurationFactory $siteConfigurationFactory,
        private GetPageUrlAction $getPageUrlAction,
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

        $xml = new SimpleXMLElement($filename, 0, true);

        $this->filesystem->remove($outputDirectory);
        $this->filesystem->mkdir($outputDirectory);

        foreach ($xml->xpath('file/class|file/interface') as $class) {
            $this->processClassNode(
                $class,
                $outputDirectory
            );
        }
    }

    /**
     * Process class nodes.
     *
     * @param SimpleXMLElement $class
     * @param string $outputDirectory
     *
     * @return void
     */
    private function processClassNode(SimpleXMLElement $class, string $outputDirectory): void
    {
        $header = [
            'nav' => [
                [
                    'name' => 'Methods',
                    'value' => [],
                ],
                [
                    'name' => 'Constants',
                    'value' => [],
                ],
            ],
        ];

        foreach ($class->xpath('method') as $method) {
            $url = $this->getNodeMethodPageUrl($method);

            if ($this->isAllowedNode($method) && $url) {
                $header['nav'][0]['value'][] = [
                    'href' => $url,
                    'name' => (string) $method->name,
                ];
            }
        }

        foreach ($class->xpath('constant') as $constant) {
            $url = $this->getNodeMethodPageUrl($constant);

            if ($this->isAllowedNode($constant) && $url) {
                $header['nav'][1]['value'][] = [
                    'href' => $url,
                    'name' => (string) $constant->name,
                ];
            }
        }

        foreach ($header['nav'] as $index => $nav) {
            if (!$header['nav'][$index]['value']) {
                unset($header['nav'][$index]);
                continue;
            }

            \usort(
                $header['nav'][$index]['value'],
                fn ($a, $b) =>  strcmp($a['name'], $b['name']),
            );
        }

        if ($header['nav']) {
            $this->generateClassPage(
                $class,
                $header,
                $outputDirectory
            );
        }

        foreach ($class->xpath('method|constant') as $method) {
            $url = $this->getNodeMethodPageUrl($method);

            if ($this->isAllowedNode($method) && $url) {
                $this->processMethodNode($class, $method, $header, $outputDirectory);
            }
        }
    }

    /**
     * Generates class page.
     *
     * @param SimpleXMLElement $class
     * @param array $header
     * @param string $outputDirectory
     *
     * @return void
     */
    private function generateClassPage(
        SimpleXMLElement $class,
        array $header,
        string $outputDirectory
    ): void {
        $description = (string) $class->docblock->description;
        $longDescription = $this->formatDescriptionAction->execute((string) $class->docblock->{'long-description'});

        $result = [
            $this->buildPageHeaderAction->execute([
                'title' => (string) $class->name,
                'signature' => $class->full_name,
                ...$header,
            ]),
            \sprintf('h2. %s', $class->full_name)
        ];

        if ($description) {
            $result[] = $description;
        }

        if ($longDescription) {
            $result[] = $longDescription;
        }

        $path = $this->getNodePagePath($class);

        if ($path) {
            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                \implode("\n\n", $result)."\n"
            );
        }
    }

    /**
     * Process method nodes.
     *
     * @param SimpleXMLElement $class
     * @param SimpleXMLElement $method
     * @param array $header
     * @param string $outputDirectory
     *
     * @return void
     */
    private function processMethodNode(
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
        $description = (string) $method->docblock->description;
        $longDescription = $this->formatDescriptionAction->execute((string) $method->docblock->{'long-description'});
        $parameters = $this->getParameterDefinitionList($arguments);
        $tags = $this->getTags($method);

        $result = [
            $this->buildPageHeaderAction->execute([
                'title' => (string) $class->name,
                'signature' => $method->full_name,
                'parent' => $class->full_name,
                ...$header,
                ...$this->getNodeLinks($method),
            ]),
            \sprintf('h2. %s::%s', $class->name, $method->name)
        ];

        if ($tags) {
            $result[] = $tags;
        }

        $result[] = \sprintf(
            'bc(language-php). %s',
            $this->getMethodSignature($class, $method, $arguments, $return)
        );

        if ($description) {
            $result[] = $description;
        }

        if ($longDescription) {
            $result[] = $longDescription;
        }

        if ($parameters) {
            $result[] = 'h2. Parameters';
            $result[] = $parameters;
        }

        $path = $this->getNodePagePath($method);

        if ($path) {
            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                implode("\n\n", $result)."\n"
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
    private function getNodeMethodPageUrl(SimpleXMLElement $node): ?string
    {
        return $this->getPageUrlAction->execute((string) $node->full_name);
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
     * @return string
     */
    private function getTags(SimpleXMLElement $node): string
    {
        $result = [];

        $deprecated = $node->xpath('docblock/tag[@name="deprecated"]');

        if (\count($deprecated)) {
            $result[] = \sprintf('%%(deprecated)Deprecated %s%%', $deprecated[0]['description']);
        }

        $since = $node->xpath('docblock/tag[@name="since"]');

        if (\count($since)) {
            $result[] = \sprintf(
                '%%(since)Since %s%%',
                \implode(', ', \array_map(fn($tag) => $tag['version'], $since))
            );
        }

        return \sprintf('p(tags). %s', \implode(' ', $result));
    }

    /**
     * @param SimpleXMLElement $method
     *
     * @return MethodArgument[]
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
                $results[] = $this->methodArgumentFactory->create(
                    $name,
                    (string) ($types[$name] ?? $argument->type),
                    $default === ''
                        ? null
                        : $default,
                    $descriptions[$name] ?? '',
                );
            }
        }

        return $results;
    }

    /**
     * @param SimpleXMLElement $method
     *
     * @return string
     */
    private function getMethodReturn(SimpleXMLElement $method): string
    {
        $return = $method->xpath('docblock/tag[@name="return"]');
        $fullName = (string) $method->full_name;

        if (\count($return)) {
            $type = (string) $return[0]['type'];

            if (\str_starts_with($fullName, \sprintf('%s::', $type))) {
                return 'self';
            }

            return $type;
        }

        return 'mixed';
    }

    /**
     * @param MethodArgument[] $arguments
     *
     * @return string
     */
    private function getParameterDefinitionList(array $arguments): string
    {
        $results = [];

        foreach ($arguments as $argument) {
            $type = $argument->getType();
            $description = $argument->getDescription();
            $default = $argument->getDefault();

            $results[] = \sprintf(';(parameter-name) %s', $argument->getName());

            if ($description) {
                $results[] = \sprintf(':(parameter-description) %s', $description);
            }

            if ($type) {
                $results[] = \sprintf(':(parameter-type) Type: @%s@', $type);
            }

            if ($default !== null) {
                $results[] = \sprintf(':(parameter-default) Default: @%s@', $default);
            }

            if (\count($results) === 1) {
                $results[] = ':(parameter-unknown) Unknown';
            }
        }

        return \implode("\n", $results);
    }

    /**
     * @param SimpleXMLElement $class
     * @param SimpleXMLElement $method
     * @param MethodArgument[] $arguments
     * @param string $return
     *
     * @return string
     */
    private function getMethodSignature(
        SimpleXMLElement $class,
        SimpleXMLElement $method,
        array $arguments,
        string $return
    ): string {
        $params = [];

        foreach ($arguments as $argument) {
            if ($argument->getDefault() !== null) {
                $params[] = \sprintf(
                    '[%s %s = %s]',
                    $argument->getType(),
                    $argument->getName(),
                    $argument->getDefault()
                );
            } else {
                $params[] = \sprintf(
                    '%s %s',
                    $argument->getType(),
                    $argument->getName(),
                );
            }
        }

        if (\count($params) > 1) {
            $params = "\n  " . \implode("\n  ", $params) . "\n";
        } else {
            $params = \implode(', ', $params);
        }

        return \sprintf(
            '%s::%s(%s): %s',
            $class->full_name,
            $method->name,
            $params,
            $return
        );
    }

    /**
     * @param SimpleXMLElement $node
     *
     * @return array
     */
    private function getNodeLinks(SimpleXMLElement $node): array
    {
        $header = [
            'related' => [
                [
                    'name' => 'See',
                    'value' => [],
                ],
            ],
        ];

        foreach ($node->xpath('docblock/tag[@name="see"]') as $tag) {
            $description = (string) ($tag['description'] ?? '');
            $link = (string) ($tag['link'] ?? '');
            $url = $this->getPageUrlAction->execute($link);

            if ($url && $link) {
                $header['related'][0]['value'][] = [
                    'href' => $url,
                    'name' => \trim(\sprintf('%s %s', $link, $description)),
                ];
            }
        }

        foreach ($header['related'] as $index => $nav) {
            if (!$header['related'][$index]['value']) {
                unset($header['related'][$index]);
                continue;
            }

            \usort(
                $header['related'][$index]['value'],
                fn ($a, $b) =>  strcmp($a['name'], $b['name']),
            );
        }

        return $header;
    }
}
