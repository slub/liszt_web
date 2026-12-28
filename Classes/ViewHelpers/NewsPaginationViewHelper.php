<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class NewsPaginationViewHelper extends AbstractViewHelper
{
    public const MAXIMUM_LINKS = 3;

    public function initializeArguments(): void
    {
        $this->registerArgument('paginator', ArrayPaginator::class, 'The paginator that the pagination is to be calculated for', true);
    }

    public function render(): SlidingWindowPagination
    {
        return new SlidingWindowPagination(
            $this->arguments['paginator'],
            self::MAXIMUM_LINKS
        );
    }
}
