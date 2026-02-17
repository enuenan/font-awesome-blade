<?php

namespace Enuenan\FontAwesomeBlade;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Enuenan\FontAwesomeBlade\Commands\FontAwesomeBladeCommand;

class FontAwesomeBladeServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('font-awesome-blade')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_font_awesome_blade_table')
            ->hasCommand(FontAwesomeBladeCommand::class);
    }
}
