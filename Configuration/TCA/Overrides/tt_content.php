<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

(static function (): void {
    $ll = 'LLL:EXT:soho/Resources/Private/Language/locallang_db.xlf:';
    $flexForm = 'FILE:EXT:soho/Configuration/FlexForms/flexform_ds.xml';
    $isV14 = (new Typo3Version())->getMajorVersion() >= 14;

    // TYPO3 v14 adds the "Plugin" tab with pi_flexform itself (7th argument, ignored by v13)
    $signature = ExtensionUtility::registerPlugin(
        'Soho',
        'Fesoho',
        $ll . 'plugin.title',
        'soho-plugin',
        'plugins',
        $ll . 'plugin.description',
        $flexForm
    );

    if (!$isV14) {
        ExtensionManagementUtility::addToAllTCAtypes(
            'tt_content',
            '--div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:plugin, pi_flexform',
            $signature,
            'after:palette:headers'
        );
        ExtensionManagementUtility::addPiFlexFormValue('*', $flexForm, $signature);
    }

    // Record storage pages of the opening hours records
    ExtensionManagementUtility::addToAllTCAtypes('tt_content', 'pages, recursive', $signature, 'after:pi_flexform');
    $GLOBALS['TCA']['tt_content']['types'][$signature]['columnsOverrides']['pages']['label'] = $ll . 'plugin.pages';
    $GLOBALS['TCA']['tt_content']['types'][$signature]['columnsOverrides']['pages']['description'] = $ll . 'plugin.pages.description';
})();
