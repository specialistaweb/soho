<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

$icons = [];
foreach (['plugin', 'normal', 'exceptions', 'closed', 'holiday'] as $name) {
    $icons['soho-' . $name] = [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:soho/Resources/Public/Icons/' . $name . '.svg',
    ];
}
return $icons;
