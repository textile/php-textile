<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Data;

/**
 * Method argument factory.
 */
readonly final class MethodArgumentFactory
{
    /**
     * Create new method argument instance.
     */
    public function create(
        string $name,
        string $type,
        ?string $default,
        string $description,
    ): MethodArgument {
        return new MethodArgument(
            $name,
            $type,
            $default,
            $description
        );
    }
}
