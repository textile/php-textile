<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Page\Content;

use Netcarver\Textile\Website\Phpdoc\BuildPageHeaderAction;
use Netcarver\Textile\Website\Phpdoc\FormatDescriptionAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetArgumentsAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetLinksAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetReturnAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetSignatureAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetTagsAction;
use SimpleXMLElement;

/**
 * Get method page action.
 */
readonly final class GetMethodPageAction
{
    public function __construct(
        private FormatDescriptionAction $formatDescriptionAction,
        private BuildPageHeaderAction $buildPageHeaderAction,
        private GetArgumentsAction $getArgumentsAction,
        private GetReturnAction $getReturnAction,
        private GetSignatureAction $getSignatureAction,
        private GetLinksAction $getLinksAction,
        private GetTagsAction $getTagsAction,
    ) {
    }

    /**
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param SimpleXMLElement $method
     * @param array $header
     *
     * @return string
     */
    public function execute(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        SimpleXMLElement $method,
        array $header,
    ): string {
        $arguments = $this->getArgumentsAction->execute($method);
        $return = $this->getReturnAction->execute($method);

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
                'signature' => $this->getSignatureAction->execute($method, $arguments, $return['types'] ?? []),
                'tags' => $this->getTagsAction->execute($method),
                'arguments' => $arguments,
                'api' => !!$method->xpath('docblock/tag[@name="api"]'),
                'deprecated' => !!$method->xpath('docblock/tag[@name="deprecated"]')
                    || !!$class->xpath('docblock/tag[@name="deprecated"]'),
                ...$header,
                ...$this->getLinksAction->execute($method),
            ]),
        ];

        if ($longDescription) {
            $result[] = $longDescription;
        }

        return \implode("\n\n", $result) . "\n";
    }
}
