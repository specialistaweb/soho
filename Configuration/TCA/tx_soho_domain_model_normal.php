<?php

declare(strict_types=1);

$ll = 'LLL:EXT:soho/Resources/Private/Language/locallang_db.xlf:';
$table = 'tx_soho_domain_model_normal';

$tca = [
    'ctrl' => [
        'title' => $ll . $table,
        'label' => 'name',
        'label_alt' => 'starttimenormaldate,endtimenormaldate',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'default_sortby' => 'starttimenormaldate DESC',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'typeicon_classes' => ['default' => 'soho-normal'],
        'security' => ['ignorePageTypeRestriction' => true],
    ],
    'types' => [
        '0' => [
            'showitem' => '
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    name, --palette--;' . $ll . 'common.period;period, text,
                --div--;' . $ll . 'tabs.hours,
                    --palette--;' . $ll . 'day.mon;mon,
                    --palette--;' . $ll . 'day.tue;tue,
                    --palette--;' . $ll . 'day.wed;wed,
                    --palette--;' . $ll . 'day.thu;thu,
                    --palette--;' . $ll . 'day.fri;fri,
                    --palette--;' . $ll . 'day.sat;sat,
                    --palette--;' . $ll . 'day.sun;sun,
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
        'period' => ['showitem' => 'starttimenormaldate, endtimenormaldate'],
        'language' => ['showitem' => 'sys_language_uid, l10n_parent'],
        'visibility' => ['showitem' => 'hidden, --linebreak--, starttime, endtime'],
        'mon' => ['showitem' => 'monamf, monamt, monpmf, monpmt'],
        'tue' => ['showitem' => 'tueamf, tueamt, tuepmf, tuepmt'],
        'wed' => ['showitem' => 'wedamf, wedamt, wedpmf, wedpmt'],
        'thu' => ['showitem' => 'thuamf, thuamt, thupmf, thupmt'],
        'fri' => ['showitem' => 'friamf, friamt, fripmf, fripmt'],
        'sat' => ['showitem' => 'satamf, satamt, satpmf, satpmt'],
        'sun' => ['showitem' => 'sunamf, sunamt, sunpmf, sunpmt'],
    ],
    'columns' => [
        'starttimenormaldate' => [
            'label' => $ll . 'common.from',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'date', 'required' => true, 'default' => 0],
        ],
        'endtimenormaldate' => [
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
        'monamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'monamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'monpmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'monpmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'tueamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'tueamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'tuepmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'tuepmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'wedamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'wedamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'wedpmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'wedpmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'thuamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'thuamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'thupmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'thupmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'friamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'friamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'fripmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'fripmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'satamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'satamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'satpmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'satpmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'sunamf' => [
            'label' => $ll . 'hours.amf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'sunamt' => [
            'label' => $ll . 'hours.amt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'sunpmf' => [
            'label' => $ll . 'hours.pmf',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'sunpmt' => [
            'label' => $ll . 'hours.pmt',
            'l10n_mode' => 'exclude',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        // field of version 8, no longer used
        'alttext' => ['config' => ['type' => 'passthrough']],
    ],
];

// TYPO3 v13 only: v14 searches all text fields automatically (ctrl.searchFields was removed)
if ((new \TYPO3\CMS\Core\Information\Typo3Version())->getMajorVersion() < 14) {
    $tca['ctrl']['searchFields'] = 'name,text,notes';
}

return $tca;
