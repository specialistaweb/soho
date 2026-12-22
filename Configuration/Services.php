<?php

declare(strict_types=1);

use Specialistaweb\Soho\Controller\NormalController;
use Specialistaweb\Soho\Upgrades\PluginToContentTypeUpgradeV13;
use Specialistaweb\Soho\Upgrades\PluginToContentTypeUpgradeV14;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->private();

    $services->load('Specialistaweb\\Soho\\', __DIR__ . '/../Classes/')
        ->exclude([__DIR__ . '/../Classes/Upgrades/']);

    $services->set(NormalController::class)->public();

    // Upgrade wizard: base classes live in EXT:core since TYPO3 v14 and in EXT:install in v13
    if (class_exists(\TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate::class)) {
        $services->set(PluginToContentTypeUpgradeV14::class)->public();
    } elseif (class_exists(\TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate::class)) {
        $services->set(PluginToContentTypeUpgradeV13::class)->public();
    }
};
