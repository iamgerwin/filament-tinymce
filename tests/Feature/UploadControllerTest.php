<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(new class () implements Authenticatable {
        public function getAuthIdentifierName()
        {
            return 'id';
        }

        public function getAuthIdentifier()
        {
            return 1;
        }

        public function getAuthPassword()
        {
            return 'password';
        }

        public function getAuthPasswordName()
        {
            return 'password';
        }

        public function getRememberToken()
        {
            return '';
        }

        public function setRememberToken($value)
        {
        }

        public function getRememberTokenName()
        {
            return '';
        }
    });
});

it('rejects upload when disabled', function () {
    config(['filament-tinymce.upload_images.enabled' => false]);

    $response = $this->post(route('filament-tinymce.upload'), [
        'file' => UploadedFile::fake()->image('test.jpg'),
    ]);

    $response->assertStatus(403);
    $response->assertJson(['error' => 'Upload is disabled']);
});

it('validates file upload', function () {
    config(['filament-tinymce.upload_images.enabled' => true]);

    $response = $this->post(route('filament-tinymce.upload'), []);

    $response->assertStatus(302);
    $response->assertSessionHasErrors('file');
});

it('validates file size', function () {
    config([
        'filament-tinymce.upload_images.enabled' => true,
        'filament-tinymce.upload_images.max_size' => 1024,
    ]);

    $response = $this->post(route('filament-tinymce.upload'), [
        'file' => UploadedFile::fake()->image('test.jpg')->size(2048),
    ]);

    $response->assertStatus(302);
    $response->assertSessionHasErrors('file');
});

it('successfully uploads image', function () {
    config([
        'filament-tinymce.upload_images.enabled' => true,
        'filament-tinymce.upload_images.folder' => 'tinymce',
        'filament-tinymce.upload_images.disk' => 'public',
    ]);

    $file = UploadedFile::fake()->image('test.jpg');

    $response = $this->post(route('filament-tinymce.upload'), [
        'file' => $file,
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure(['location']);

    Storage::disk('public')->assertExists('tinymce');
});

it('returns correct file url', function () {
    config([
        'filament-tinymce.upload_images.enabled' => true,
        'filament-tinymce.upload_images.folder' => 'uploads',
    ]);

    $file = UploadedFile::fake()->image('test.png');

    $response = $this->post(route('filament-tinymce.upload'), [
        'file' => $file,
    ]);

    $response->assertStatus(200);
    $json = $response->json();

    expect($json)->toHaveKey('location');
    expect($json['location'])->toContain('/storage/uploads/');
    expect($json['location'])->toContain('.png');
});
