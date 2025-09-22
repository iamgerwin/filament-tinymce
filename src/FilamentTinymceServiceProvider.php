<?php

declare(strict_types=1);

namespace Iamgerwin\FilamentTinymce;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\Route;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentTinymceServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-tinymce';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            ->hasAssets()
            ->hasRoute('web')
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->publishAssets()
                    ->askToStarRepoOnGitHub('iamgerwin/filament-tinymce');
            });
    }

    public function packageRegistered(): void
    {
        parent::packageRegistered();

        $this->registerRoutes();
    }

    public function packageBooted(): void
    {
        parent::packageBooted();

        FilamentAsset::register(
            [
                AlpineComponent::make('tinymce-editor', __DIR__ . '/../resources/dist/filament-tinymce.js'),
                Css::make('tinymce-editor', __DIR__ . '/../resources/dist/filament-tinymce.css'),
                Js::make('tinymce', 'https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js')->loadedOnRequest(),
            ],
            'iamgerwin/filament-tinymce'
        );
    }

    protected function registerRoutes(): void
    {
        Route::post('/filament-tinymce/upload', [Controllers\TinymceUploadController::class, 'upload'])
            ->middleware(['web', 'auth'])
            ->name('filament-tinymce.upload');
    }
}
