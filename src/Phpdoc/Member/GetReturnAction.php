<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member;

use SimpleXMLElement;

/**
 * Get return action.
 */
readonly final class GetReturnAction
{
    /**
     * @param SimpleXMLElement $method
     *
     * @return array
     */
    public function execute(SimpleXMLElement $method): array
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
}
