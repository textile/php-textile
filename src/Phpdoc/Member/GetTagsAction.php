<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member;

use SimpleXMLElement;

/**
 * Get tags action.
 */
readonly final class GetTagsAction
{
    /**
     * @param SimpleXMLElement $member
     *
     * @return array
     */
    public function execute(SimpleXMLElement $member): array
    {
        $tags = $member->xpath('docblock/tag[@name="deprecated"]|docblock/tag[@name="since"]');

        return \array_values(\array_map(static function ($tag) {
            return [
                'name' => (string) $tag['name'],
                'version' => (string) $tag['version'],
                'description' => (string) $tag['description'],
            ];
        }, $tags));
    }
}
