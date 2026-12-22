<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member;

use SimpleXMLElement;

/**
 * Get signature action.
 */
readonly final class GetSignatureAction
{
    /**
     * @param SimpleXMLElement $member
     * @param array $arguments
     * @param string[] $return
     *
     * @return string|null
     */
    public function execute(
        SimpleXMLElement $member,
        array $arguments = [],
        array $return = []
    ): ?string {
        $name = $member->getName();

        if ($name === 'constant') {
            return $this->getConstantSignature($member);
        }

        if ($name === 'method') {
            return $this->getMethodSignature(
                $member,
                $arguments,
                $return
            );
        }

        return null;
    }

    private function getConstantSignature(SimpleXMLElement $member): string
    {
        return \sprintf(
            '%s const %s = %s',
            $member['visibility'] ?? 'public',
            $member->full_name,
            $member->value
        );
    }

    private function getMethodSignature(
        SimpleXMLElement $member,
        array $arguments,
        array $return
    ): string {
        $params = [];

        foreach ($arguments as $argument) {
            if (isset($argument['default'])) {
                $params[] = \sprintf(
                    '%s $%s = %s',
                    $argument['type'],
                    $argument['name'],
                    $argument['default']
                );
            } else {
                $params[] = \sprintf(
                    '%s $%s',
                    $argument['type'],
                    $argument['name'],
                );
            }
        }

        if (\count($params) > 1) {
            $params = "\n  " . \implode(",\n  ", $params) . "\n";
        } else {
            $params = \implode(', ', $params);
        }

        $keywords = [];

        if (($member['final'] ?? 'false') === 'true') {
            $keywords[] = 'final';
        }

        if (($member['abstract'] ?? 'false') === 'true') {
            $keywords[] = 'abstract';
        }

        $keywords[] = $member['visibility'] ?? 'public';

        if (($member['static'] ?? 'false') === 'true') {
            $keywords[] = 'static';
        }

        if (($member['returnByReference'] ?? 'false') === 'true') {
            $returnByReference = '&';
        } else {
            $returnByReference = '';
        }

        $name = \str_replace('()', '', (string) $member->full_name);

        if ($return) {
            return \sprintf(
                '%s %s%s(%s): %s',
                \implode(' ', $keywords),
                $name,
                $returnByReference,
                $params,
                \implode('|', $return)
            );
        }

        return \sprintf(
            '%s %s%s(%s)',
            \implode(' ', $keywords),
            $name,
            $returnByReference,
            $params
        );
    }
}
