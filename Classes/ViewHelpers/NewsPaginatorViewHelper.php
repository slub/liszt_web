<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class NewsPaginatorViewHelper extends AbstractViewHelper
{
    public const ITEMS_PER_PAGE = 10;

    public function initializeArguments(): void
    {
        $this->registerArgument('newsPages', 'array', 'The news pages which should be displayed', true);
        $this->registerArgument('currentPage', 'integer', 'The current page', true);
    }

    public function render(): ArrayPaginator
    {
        return new ArrayPaginator(
            $this->arguments['newsPages'],
            $this->arguments['currentPage'],
            self::ITEMS_PER_PAGE
        );
    }
}
