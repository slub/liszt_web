<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use Illuminate\Support\Collection;
use TYPO3\CMS\ContentBlocks\DataProcessing\ContentBlockData;
use TYPO3\CMS\Core\Domain\RecordInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

// Todo: use language files

final class ListCategoriesHeadlineViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('list', 'mixed', 'The array with categories (array, int and not exist is possible', true);
    }

    public function render(): string
    {
        // Content Blocks 1.x relation fields resolve to a collection/iterable of records
        $list = $this->arguments['list'];
        if ($list instanceof \Traversable) {
            $list = iterator_to_array($list);
        }

        if (!is_array($list) || count($list) === 0) {
            return self::getHTMLTag('Aktuelles');
        }

        if (count($list) === 1) {
            return self::getHTMLTag('Mehr aus dem Bereich ' . self::getTitle(reset($list)));
        }

        return self::getHTMLTag('Mehr aus den Bereichen ' . self::getTitleList($list));
    }

    /**
     * @param array<mixed> $list
     */
    private static function getTitleList(array $list): string
    {
        return Collection::wrap($list)->
        map(function ($category) {
            return self::getTitle($category);
        })->
        join(', ', ' und ');
    }

    private static function getTitle(mixed $category): string
    {
        if ($category instanceof ContentBlockData || $category instanceof RecordInterface) {
            return (string)($category->has('title') ? $category->get('title') : '');
        }
        if (is_array($category)) {
            return (string)($category['title'] ?? '');
        }
        if (is_object($category)) {
            return (string)($category->title ?? '');
        }
        return '';
    }

    private static function getHTMLTag(string $title): string
    {
        return sprintf('<h3 class="news-teaser-title">%s</h3>', $title);
    }

}
