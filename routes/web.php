<?php

declare(strict_types=1);

use Iamgerwin\FilamentTinymce\Controllers\TinymceUploadController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/filament-tinymce/upload', [TinymceUploadController::class, 'upload'])
        ->name('filament-tinymce.upload');
});
