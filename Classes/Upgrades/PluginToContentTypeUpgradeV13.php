<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS extension "soho".
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

namespace Specialistaweb\Soho\Upgrades;

use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate;

/**
 * Migrates "Insert plugin" content elements (list_type soho_fesoho) to the content type soho_fesoho,
 * including backend group permissions. The plugin mode stays in the FlexForm, nothing else changes.
 * TYPO3 v13 variant: registered by Configuration/Services.php only when its base class exists.
 */
#[UpgradeWizard('sohoPluginToContentType')]
final class PluginToContentTypeUpgradeV13 extends AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'soho: migrate the opening hours plugin to its own content type';
    }

    public function getDescription(): string
    {
        return 'Converts the "soho_fesoho" plugins from list_type to CType (required for TYPO3 v14) and updates backend user group permissions.';
    }

    protected function getListTypeToCTypeMapping(): array
    {
        return ['soho_fesoho' => 'soho_fesoho'];
    }
}
