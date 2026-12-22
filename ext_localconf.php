<?php

declare(strict_types=1);

use Specialistaweb\Soho\Controller\NormalController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

// Content type "soho_fesoho". Cacheable: the page cache expires at midnight and is flushed
// when a soho record changes (see NormalController::addCacheInformation()).
ExtensionUtility::configurePlugin(
    'Soho',
    'Fesoho',
    [NormalController::class => 'index, list'],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);
