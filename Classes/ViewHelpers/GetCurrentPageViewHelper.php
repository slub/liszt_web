<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetCurrentPageViewHelper extends AbstractViewHelper
{
    public const PAGE_ARGUMENT = 'page';

    public function render(): int
    {
        $request = null;
        if ($this->renderingContext->hasAttribute(ServerRequestInterface::class)) {
            $request = $this->renderingContext->getAttribute(ServerRequestInterface::class);
        }
        $params = $request instanceof ServerRequestInterface ? $request->getQueryParams() : [];
        return isset($params[self::PAGE_ARGUMENT]) ?
            (int)$params[self::PAGE_ARGUMENT]
            : 1;
    }
}
