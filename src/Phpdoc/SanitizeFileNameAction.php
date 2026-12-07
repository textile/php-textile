<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

/**
 * Sanitize filename action.
 */
class SanitizeFileNameAction
{
    /**
     * Sanitizes and normalizes the given filename.
     *
     * @param string $filename
     *
     * @return string
     */
    public function execute(string $filename): string
    {
        return \preg_replace('/[^a-z0-9\-\/_]/', '', \strtolower($filename));
    }
}
