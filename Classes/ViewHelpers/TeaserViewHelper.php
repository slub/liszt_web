<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use Illuminate\Support\Collection;
use TYPO3\CMS\ContentBlocks\DataProcessing\ContentBlockData;
use TYPO3\CMS\Core\Domain\RawRecord;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class TeaserViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('newsPages', 'array', 'The news pages which should be displayed', true);
        $this->registerArgument('rowLength', 'integer', 'The count of the news pages which should be displayed per row', true);
        // Content Blocks 1.x: caller can be the raw record object (RawRecord) or the
        // content block data object (ContentBlockData) of the calling page.
        $this->registerArgument('caller', 'mixed', 'The page which calls the view helper');
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function render(): array
    {
        $caller = $this->arguments['caller'] ?? null;

        return Collection::wrap($this->arguments['newsPages'])->
            pluck('data')->
            filter(function ($page) use ($caller) {
                return self::excludeCaller($page, $caller);
            })->
            filter(function ($page) use ($caller) {
                return self::filterCategories($page, $caller);
            })->
            chunk($this->arguments['rowLength'])->
            toArray();
    }

    private static function excludeCaller(ContentBlockData $page, mixed $caller): bool
    {
        return $page->getUid() !== (int)self::readCallerValue($caller, 'uid');
    }

    private static function filterCategories(ContentBlockData $page, mixed $caller): bool
    {
        $callerCategories = self::readCallerValue($caller, 'categories');
        $callerCategoryUids = self::getCategoryUids($callerCategories);
        if ($callerCategoryUids === []) {
            // disable filter if caller is not categorized
            return true;
        }
        $pageCategoryUids = self::getCategoryUids($page->has('categories') ? $page->get('categories') : []);
        return array_intersect($pageCategoryUids, $callerCategoryUids) !== [];
    }

    private static function readCallerValue(mixed $caller, string $key): mixed
    {
        if (is_array($caller)) {
            return $caller[$key] ?? null;
        }
        if ($caller instanceof ContentBlockData || $caller instanceof RawRecord) {
            return $caller->has($key) ? $caller->get($key) : null;
        }
        return null;
    }

    /**
     * @return array<int, int>
     */
    private static function getCategoryUids(mixed $categories): array
    {
        if (!is_iterable($categories)) {
            return [];
        }
        $uids = [];
        foreach ($categories as $category) {
            if (is_array($category)) {
                $uids[] = (int)($category['uid'] ?? 0);
            } elseif ($category instanceof ContentBlockData) {
                $uids[] = $category->getUid();
            } elseif (is_object($category) && method_exists($category, 'getUid')) {
                $uids[] = (int)$category->getUid();
            } elseif (is_object($category) && method_exists($category, 'get')) {
                $uids[] = (int)$category->get('uid');
            } elseif (is_scalar($category)) {
                $uids[] = (int)$category;
            }
        }
        return array_values(array_filter($uids));
    }
}
