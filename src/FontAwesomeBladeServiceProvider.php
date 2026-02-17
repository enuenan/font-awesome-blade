<?php

namespace Enuenan\FontAwesomeBlade;

use Enuenan\FontAwesomeBlade\Commands\DownloadFontAwesomeSvgs;
use Enuenan\FontAwesomeBlade\Components\Fa;
use Enuenan\FontAwesomeBlade\Http\Middleware\InjectFontAwesome;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Compilers\BladeCompiler;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FontAwesomeBladeServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('font-awesome-blade')
            ->hasConfigFile('font-awesome-blade-user') // USER config only
            ->hasViews();
    }

    public function register(): void
    {
        parent::register();

        // 🔹 Merge INTERNAL config (not publishable)
        $this->mergeConfigFrom(
            __DIR__ . '/../resources/config/internal.php',
            'font-awesome-blade'
        );

        // 🔹 Register Blade precompiler safely
        $this->callAfterResolving('blade.compiler', function (BladeCompiler $compiler) {
            $compiler->precompiler(
                fn(string $value) => $this->rewriteFaIconTags($value)
            );
        });
    }

    public function bootingPackage(): void
    {
        // 🔹 Register main component
        Blade::component('fabi', Fa::class);

        // 🔹 Register anonymous components (if any)
        Blade::anonymousComponentPath(
            __DIR__ . '/../resources/views/components'
        );

        // 🔹 Auto inject middleware into web group
        if (config('font-awesome-blade-user.auto_inject', true)) {
            $kernel = $this->app->make(Kernel::class);
            $group = config('font-awesome-blade-user.inject_group', 'web');
            $kernel->appendMiddlewareToGroup($group, InjectFontAwesome::class);
        }

        if ($this->app->runningInConsole()) {
            $this->commands([
                DownloadFontAwesomeSvgs::class,
            ]);
        }

        Blade::directive('faStyles', fn() => "<?php echo view('font-awesome-blade::fa-styles')->render(); ?>");
    }

    private function rewriteFaIconTags(string $value): string
    {
        // Self-closing
        $value = preg_replace_callback(
            '/<x-fa-([a-z0-9\-_]+)(\s[^>]*?)?\s*\/>/i',
            fn($m) => '<x-fa icon="' . $m[1] . '"' . ($m[2] ?? '') . ' />',
            $value
        );

        // Opening
        $value = preg_replace_callback(
            '/<x-fa-([a-z0-9\-_]+)(\s[^>]*?)?>/i',
            fn($m) => '<x-fa icon="' . $m[1] . '"' . ($m[2] ?? '') . '>',
            $value
        );

        // Closing
        $value = preg_replace(
            '/<\/x-fa-([a-z0-9\-_]+)\s*>/i',
            '</x-fa>',
            $value
        );

        return $value;
    }
}
