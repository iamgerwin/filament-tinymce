<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

it('registers the package', function () {
    expect(class_exists('Iamgerwin\FilamentTinymce\FilamentTinymceServiceProvider'))->toBeTrue();
});

it('publishes configuration file', function () {
    $this->artisan('vendor:publish', [
        '--provider' => 'Iamgerwin\FilamentTinymce\FilamentTinymceServiceProvider',
        '--tag' => 'filament-tinymce-config',
    ])->assertExitCode(0);

    $this->assertFileExists(config_path('filament-tinymce.php'));
});

it('loads configuration', function () {
    expect(config('filament-tinymce'))->toBeArray();
    expect(config('filament-tinymce.api_key'))->toBe('');
    expect(config('filament-tinymce.cloud_channel'))->toBe('6');
    expect(config('filament-tinymce.plugins'))->toBeArray();
});

it('registers upload route when enabled', function () {
    config(['filament-tinymce.upload_images.enabled' => true]);

    expect(Route::has('filament-tinymce.upload'))->toBeTrue();
});

it('loads views', function () {
    expect(view()->exists('filament-tinymce::forms.components.tinymce-editor'))->toBeTrue();
});
