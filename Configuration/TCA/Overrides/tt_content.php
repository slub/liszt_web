<?php

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

// Content Blocks 1.x / TYPO3 v13: register the content element group for the
// CType selector and the NewContentElementWizard via TCA item groups.
ExtensionManagementUtility::addTcaSelectItemGroup(
    'tt_content',
    'CType',
    'liszt_portal',
    'Liszt Portal',
    'before:default'
);

// Only apply once Content Blocks has generated the column (after the
// folder-structure migration in upgrade phase 3). Without the guard this
// override would create a TCA column without "type" under TYPO3 13.4.
if (isset($GLOBALS['TCA']['tt_content']['columns']['slub_pageteaser_pageteaseruid']['config']['type'])) {
    $GLOBALS['TCA']['tt_content']['columns']['slub_pageteaser_pageteaseruid']['config']['size'] = 1;
    // TYPO3 v13 TCA: the option is called "elementBrowserEntryPoints" (plural).
    $GLOBALS['TCA']['tt_content']['columns']['slub_pageteaser_pageteaseruid']['config']['elementBrowserEntryPoints'] = [
        '_default_' => '###CURRENT_PID###',
    ];
    $GLOBALS['TCA']['tt_content']['columns']['slub_pageteaser_pageteaseruid']['config']['fieldControl'] = [
        'editPopup' => ['disabled' => true],
        'addRecord' => ['disabled' => true],
        'listModule' => ['disabled' => true],
    ];
}
