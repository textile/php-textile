<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member;

use Netcarver\Textile\Website\Phpdoc\BuildPageHeaderAction;
use Netcarver\Textile\Website\Phpdoc\FormatDescriptionAction;
use Netcarver\Textile\Website\Phpdoc\GetPagePathAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetArgumentsAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetLinksAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetReturnAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetSignatureAction;
use Netcarver\Textile\Website\Phpdoc\Page\Content\GetClassPageAction;
use Netcarver\Textile\Website\Phpdoc\Page\Content\GetMethodPageAction;
use Netcarver\Textile\Website\Phpdoc\Page\Content\GetNamespacePageAction;
use Netcarver\Textile\Website\Phpdoc\SanitizeFilePathAction;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Is allowed action.
 */
readonly final class IsAllowedAction
{
    /**
     * Checks whether the member can be included in the documentation.
     *
     * @param SimpleXMLElement $member
     *
     * @return bool
     */
    public function execute(SimpleXMLElement $member): bool
    {
        return !!$member->xpath('docblock/tag[@name="api"]');
    }
}
