<?php

declare(strict_types=1);

namespace Slub\LisztWeb\ViewHelpers;

use TYPO3\CMS\Core\Type\File\ImageInfo;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetImageDimensionsViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('imgPath', 'string', 'The path to the image like /fileadmin/user_upload/Biografie_Bilder/Liszt-Kind-01.jpg ', true);
    }

    /**
     * @return array{width: int, height: int}
     */
    public function render(): array
    {
        // remove first slash from image path because working directory getcwd() is with last slash and decode url with urldecode for the real filename in path
        $imgPath = urldecode(ltrim((string)$this->arguments['imgPath'], '/'));

        $imageInfoObject = GeneralUtility::makeInstance(ImageInfo::class, $imgPath);

        $returnArray = [
            'width' => $imageInfoObject->getWidth(),
            'height' => $imageInfoObject->getHeight(),
        ];

        return $returnArray;
    }
}
