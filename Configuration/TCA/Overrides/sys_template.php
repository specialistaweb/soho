<?php

declare(strict_types=1);

defined('TYPO3') or die();

// Static template for sites without site sets (site sets: Configuration/Sets/Soho)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile('soho', 'Configuration/TypoScript', 'Soho - opening hours');
