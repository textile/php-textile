<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

use Symfony\Component\Yaml\Yaml;

/**
 * Build page header action.
 */
readonly final class BuildPageHeaderAction
{
    private const TEMPLATE = <<<EOF
---
{{content}}
---
EOF;

    /**
     * Builds Sculpin page header from the given data.
     */
    public function execute(
        array $data
    ): string {
        $data['layout'] = $data['layout'] ?? 'api';
        $data['section'] = $data['section'] ?? 'docs';
        $data['use'] = $data['use'] ?? ['docs'];

        return strtr(self::TEMPLATE, [
            '{{content}}' => Yaml::dump($data),
        ]);
    }
}
