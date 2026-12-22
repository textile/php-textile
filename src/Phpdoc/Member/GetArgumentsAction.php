<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member;

use SimpleXMLElement;

/**
 * Get arguments action.
 */
readonly final class GetArgumentsAction
{
    /**
     * @param SimpleXMLElement $member
     *
     * @return array
     */
    public function execute(SimpleXMLElement $member): array
    {
        $results = [];
        $descriptions = [];
        $types = [];

        foreach ($member->xpath('docblock/tag[@name="param"]') as $param) {
            $name = (string) ($param['variable'] ?? '');

            if ($name) {
                $descriptions[$name] = (string) ($param['description'] ?? '');
                $types[$name] = (string) ($param['type'] ?? '');
            }
        }

        foreach ($member->argument as $argument) {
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
}
