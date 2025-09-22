<?php

declare(strict_types=1);

use Iamgerwin\FilamentTinymce\Forms\Components\TinymceEditor;

it('can create a tinymce editor instance', function () {
    $field = TinymceEditor::make('content');

    expect($field)->toBeInstanceOf(TinymceEditor::class);
    expect($field->getName())->toBe('content');
});

it('can set api key', function () {
    $field = TinymceEditor::make('content')
        ->apiKey('test-api-key');

    expect($field->getApiKey())->toBe('test-api-key');
});

it('can set cloud channel', function () {
    $field = TinymceEditor::make('content')
        ->cloudChannel('7');

    expect($field->getCloudChannel())->toBe('7');
});

it('can set plugins', function () {
    $plugins = ['link', 'image', 'code'];
    $field = TinymceEditor::make('content')
        ->plugins($plugins);

    expect($field->getPlugins())->toBe($plugins);
});

it('can set toolbar', function () {
    $toolbar = ['bold italic', 'link image'];
    $field = TinymceEditor::make('content')
        ->toolbar($toolbar);

    expect($field->getToolbar())->toBe($toolbar);
});

it('can set min height', function () {
    $field = TinymceEditor::make('content')
        ->minHeight(400);

    expect($field->getMinHeight())->toBe(400);
});

it('can set max height', function () {
    $field = TinymceEditor::make('content')
        ->maxHeight(800);

    expect($field->getMaxHeight())->toBe(800);
});

it('can enable menu bar', function () {
    $field = TinymceEditor::make('content')
        ->showMenuBar();

    expect($field->shouldShowMenuBar())->toBeTrue();
});

it('can enable image uploads', function () {
    $field = TinymceEditor::make('content')
        ->uploadImages();

    expect($field->canUploadImages())->toBeTrue();
});

it('can set upload disk', function () {
    $field = TinymceEditor::make('content')
        ->uploadDisk('s3');

    expect($field->getUploadDisk())->toBe('s3');
});

it('can set upload directory', function () {
    $field = TinymceEditor::make('content')
        ->uploadDirectory('uploads/tinymce');

    expect($field->getUploadDirectory())->toBe('uploads/tinymce');
});

it('can set upload max size', function () {
    $field = TinymceEditor::make('content')
        ->uploadMaxSize(4096);

    expect($field->getUploadMaxSize())->toBe(4096);
});

it('can set simple mode', function () {
    $field = TinymceEditor::make('content')
        ->simple();

    expect($field->getToolbar())->toBe(['bold italic underline | bullist numlist | link']);
    expect($field->getPlugins())->toBe(['lists', 'link']);
    expect($field->shouldShowMenuBar())->toBeFalse();
});

it('adds image plugin when upload is enabled', function () {
    $field = TinymceEditor::make('content')
        ->plugins(['link', 'lists'])
        ->uploadImages();

    expect($field->getPlugins())->toContain('image');
});

it('generates correct init configuration', function () {
    $field = TinymceEditor::make('content')
        ->minHeight(300)
        ->maxHeight(600)
        ->showMenuBar()
        ->plugins(['link', 'image'])
        ->toolbar('bold italic | link image');

    $init = $field->getInit();

    expect($init)->toHaveKey('min_height', 300);
    expect($init)->toHaveKey('max_height', 600);
    expect($init)->toHaveKey('menubar', true);
    expect($init)->toHaveKey('plugins', 'link image');
    expect($init)->toHaveKey('toolbar', 'bold italic | link image');
});

it('includes upload configuration when enabled', function () {
    $field = TinymceEditor::make('content')
        ->uploadImages();

    $init = $field->getInit();

    expect($init)->toHaveKey('images_upload_url');
    expect($init)->toHaveKey('images_upload_credentials', true);
    expect($init)->toHaveKey('automatic_uploads', true);
    expect($init)->toHaveKey('images_reuse_filename', true);
});
