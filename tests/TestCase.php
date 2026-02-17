<?php

namespace Enuenan\FontAwesomeBlade\Tests;

use Enuenan\FontAwesomeBlade\FontAwesomeBladeServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            fn(string $modelName) => 'Enuenan\\FontAwesomeBlade\\Database\\Factories\\' . class_basename($modelName) . 'Factory'
        );
    }

    protected function getPackageProviders($app)
    {
        return [
            FontAwesomeBladeServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');

        /*
         foreach (\Illuminate\Support\Facades\File::allFiles(__DIR__ . '/../database/migrations') as $migration) {
            (include $migration->getRealPath())->up();
         }
         */
    }

    protected function defineEnvironment($app)
    {
        // package config defaults
        $app['config']->set('font-awesome-blade-user.default_family', 'classic');
        $app['config']->set('font-awesome-blade-user.default_style', 'solid');
        $app['config']->set('font-awesome-blade-user.allowed_styles', ['solid', 'regular']);
        $app['config']->set('font-awesome-blade-user.allowed_families', ['classic']);
        $app['config']->set('font-awesome-blade-user.mode', 'webfonts');
    }
}
