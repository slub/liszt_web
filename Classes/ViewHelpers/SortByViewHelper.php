<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use Illuminate\Support\Collection;
use TYPO3\CMS\ContentBlocks\DataProcessing\ContentBlockData;
use TYPO3\CMS\Core\Domain\RecordInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class SortByViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        // Content Blocks 1.x relation fields resolve to a collection/iterable of records
        $this->registerArgument('data', 'mixed', 'Array or iterable to be sorted', true);
        $this->registerArgument('field', 'string', 'Field to be sorted', true);
        $this->registerArgument('order', 'string', 'The sort Order asc or desc', false, '');
    }

    /**
     * @return array<int, mixed>
     */
    public function render(): array
    {
        $data = $this->arguments['data'];
        if ($data instanceof \Traversable) {
            $data = iterator_to_array($data);
        }

        return self::sort((array)$data, (string)$this->arguments['field'], (string)$this->arguments['order']);
    }

    /**
     * @param array<int|string, mixed> $data
     * @return array<int, mixed>
     */
    private static function sort(array $data, string $field, string $order): array
    {
        return Collection::wrap($data)
            ->sortBy(
                static fn($item) => self::getFieldValue($item, $field),
                SORT_REGULAR,
                $order === 'desc'
            )
            ->values()
            ->toArray();
    }

    private static function getFieldValue(mixed $item, string $field): mixed
    {
        if (is_array($item)) {
            return $item[$field] ?? null;
        }
        if ($item instanceof ContentBlockData || $item instanceof RecordInterface) {
            return $item->has($field) ? $item->get($field) : null;
        }
        if (is_object($item)) {
            return $item->{$field} ?? null;
        }
        return null;
    }
}
