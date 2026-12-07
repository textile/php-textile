<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Data;

/**
 * Method argument.
 */
readonly final class MethodArgument
{
    public function __construct(
        private string $name,
        private string $type,
        private ?string $default,
        private string $description,
    ) {
    }

    /**
     * Gets argument name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Gets argument type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Gets argument default value.
     *
     * @return string|null
     */
    public function getDefault(): ?string
    {
        return $this->default;
    }

    /**
     * Gets argument description.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
}
