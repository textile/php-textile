<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member;

use SimpleXMLElement;

/**
 * Generate pages action.
 */
readonly final class GetLinksAction
{
    /**
     * @param SimpleXMLElement $member
     *
     * @return array<string, string[]>
     */
    public function execute(SimpleXMLElement $member): array
    {
        $see = [];
        $header = [];

        foreach ($member->xpath('docblock/tag[@name="see"]') as $tag) {
            $see[] = (string) ($tag['link'] ?? '');
        }

        if ($see) {
            $header['see'] = $see;
        }

        return $header;
    }
}
