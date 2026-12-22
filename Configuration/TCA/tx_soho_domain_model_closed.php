<?php

declare(strict_types=1);

$ll = 'LLL:EXT:soho/Resources/Private/Language/locallang_db.xlf:';
$table = 'tx_soho_domain_model_closed';

$tca = [
    'ctrl' => [
        'title' => $ll . $table,
        'label' => 'name',
        'label_alt' => 'starttimecloseddate,endtimecloseddate',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'default_sortby' => 'starttimecloseddate DESC',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'typeicon_classes' => ['default' => 'soho-closed'],
        'security' => ['ignorePageTypeRestriction' => true],
    ],
    'types' => [
        '0' => [
            'showitem' => '
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    name, --palette--;' . $ll . 'common.period;period, text,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
                    notes,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                    --palette--;;language,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                    --palette--;;visibility
            ',
        ],
    ],
    'palettes' => [
        'period' => ['showitem' => 'starttimecloseddate, endtimecloseddate'],
        'language' => ['showitem' => 'sys_language_uid, l10n_parent'],
        'visibility' => ['showitem' => 'hidden, --linebreak--, starttime, endtime'],
    ],
    'columns' => [
        'starttimecloseddate' => [
            'label' => $ll . 'common.from',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'date', 'required' => true, 'default' => 0],
        ],
        'endtimecloseddate' => [
            'label' => $ll . 'common.to',
            'description' => $ll . 'common.to.description',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'date', 'required' => true, 'default' => 0],
        ],
        'name' => [
            'label' => $ll . 'common.name',
            'config' => ['type' => 'input', 'size' => 40, 'max' => 255, 'eval' => 'trim'],
        ],
        'text' => [
            'label' => $ll . 'common.text',
            'description' => $ll . 'common.text.description',
            'config' => ['type' => 'text', 'cols' => 40, 'rows' => 4, 'eval' => 'trim'],
        ],
        'notes' => [
            'label' => $ll . 'common.notes',
            'description' => $ll . 'common.notes.description',
            'config' => ['type' => 'text', 'cols' => 40, 'rows' => 3, 'eval' => 'trim'],
        ],
    ],
];

// TYPO3 v13 only: v14 searches all text fields automatically (ctrl.searchFields was removed)
if ((new \TYPO3\CMS\Core\Information\Typo3Version())->getMajorVersion() < 14) {
    $tca['ctrl']['searchFields'] = 'name,text,notes';
}

return $tca;
