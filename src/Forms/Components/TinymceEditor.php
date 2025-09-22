<?php

declare(strict_types=1);

namespace Iamgerwin\FilamentTinymce\Forms\Components;

use Closure;
use Filament\Forms\Components\Concerns\HasPlaceholder;
use Filament\Forms\Components\Field;
use Filament\Support\Concerns\HasExtraAlpineAttributes;

class TinymceEditor extends Field
{
    use HasExtraAlpineAttributes;
    use HasPlaceholder;

    protected string $view = 'filament-tinymce::forms.components.tinymce-editor';

    protected string | Closure | null $apiKey = null;

    protected string | Closure | null $cloudChannel = null;

    protected array | Closure $plugins = [];

    protected array | string | Closure $toolbar = [];

    protected array | Closure $init = [];

    protected bool | Closure $showMenuBar = false;

    protected int | Closure $minHeight = 256;

    protected int | Closure $maxHeight = 0;

    protected bool | Closure $isSimple = false;

    protected bool | Closure $uploadImages = false;

    protected string | Closure $uploadDisk = 'public';

    protected string | Closure $uploadDirectory = 'images';

    protected int | Closure $uploadMaxSize = 2048;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var string $apiKey */
        $apiKey = config('filament-tinymce.api_key', '');
        $this->apiKey($apiKey ?: null);

        /** @var string $cloudChannel */
        $cloudChannel = config('filament-tinymce.cloud_channel', '6');
        $this->cloudChannel($cloudChannel);

        /** @var array<string> $plugins */
        $plugins = config('filament-tinymce.plugins', []);
        $this->plugins($plugins);

        /** @var array<string>|string $toolbar */
        $toolbar = config('filament-tinymce.toolbar', []);
        $this->toolbar($toolbar);

        /** @var array<string, mixed> $init */
        $init = config('filament-tinymce.init', []);
        $this->init($init);

        /** @var bool $showMenuBar */
        $showMenuBar = config('filament-tinymce.show_menu_bar', false);
        $this->showMenuBar($showMenuBar);

        /** @var int $minHeight */
        $minHeight = config('filament-tinymce.min_height', 256);
        $this->minHeight($minHeight);

        /** @var int $maxHeight */
        $maxHeight = config('filament-tinymce.max_height', 0);
        $this->maxHeight($maxHeight);

        /** @var bool $uploadImages */
        $uploadImages = config('filament-tinymce.upload_images.enabled', false);
        $this->uploadImages($uploadImages);

        /** @var string $uploadDisk */
        $uploadDisk = config('filament-tinymce.upload_images.disk', 'public');
        $this->uploadDisk($uploadDisk);

        /** @var string $uploadDirectory */
        $uploadDirectory = config('filament-tinymce.upload_images.folder', 'images');
        $this->uploadDirectory($uploadDirectory);

        /** @var int $uploadMaxSize */
        $uploadMaxSize = config('filament-tinymce.upload_images.max_size', 2048);
        $this->uploadMaxSize($uploadMaxSize);
    }

    public function apiKey(string | Closure | null $apiKey): static
    {
        $this->apiKey = $apiKey;

        return $this;
    }

    public function cloudChannel(string | Closure | null $cloudChannel): static
    {
        $this->cloudChannel = $cloudChannel;

        return $this;
    }

    public function plugins(array | Closure $plugins): static
    {
        $this->plugins = $plugins;

        return $this;
    }

    public function toolbar(array | string | Closure $toolbar): static
    {
        $this->toolbar = $toolbar;

        return $this;
    }

    public function init(array | Closure $init): static
    {
        $this->init = $init;

        return $this;
    }

    public function showMenuBar(bool | Closure $condition = true): static
    {
        $this->showMenuBar = $condition;

        return $this;
    }

    public function minHeight(int | Closure $height): static
    {
        $this->minHeight = $height;

        return $this;
    }

    public function maxHeight(int | Closure $height): static
    {
        $this->maxHeight = $height;

        return $this;
    }

    public function simple(bool | Closure $condition = true): static
    {
        $this->isSimple = $condition;

        if ($this->evaluate($condition)) {
            $this->toolbar(['bold italic underline | bullist numlist | link']);
            $this->plugins(['lists', 'link']);
            $this->showMenuBar(false);
        }

        return $this;
    }

    public function uploadImages(bool | Closure $condition = true): static
    {
        $this->uploadImages = $condition;

        return $this;
    }

    public function uploadDisk(string | Closure $disk): static
    {
        $this->uploadDisk = $disk;

        return $this;
    }

    public function uploadDirectory(string | Closure $directory): static
    {
        $this->uploadDirectory = $directory;

        return $this;
    }

    public function uploadMaxSize(int | Closure $size): static
    {
        $this->uploadMaxSize = $size;

        return $this;
    }

    public function getApiKey(): ?string
    {
        return $this->evaluate($this->apiKey);
    }

    public function getCloudChannel(): ?string
    {
        return $this->evaluate($this->cloudChannel);
    }

    public function getPlugins(): array
    {
        $plugins = $this->evaluate($this->plugins);

        if ($this->canUploadImages() && ! in_array('image', $plugins)) {
            $plugins[] = 'image';
        }

        return $plugins;
    }

    public function getToolbar(): array | string
    {
        $toolbar = $this->evaluate($this->toolbar);

        if (is_string($toolbar)) {
            return $toolbar;
        }

        if ($this->canUploadImages() && ! in_array('image', $toolbar)) {
            $toolbar[] = 'image';
        }

        return $toolbar;
    }

    public function getInit(): array
    {
        $init = $this->evaluate($this->init);

        $init['min_height'] = $this->getMinHeight();

        if ($maxHeight = $this->getMaxHeight()) {
            $init['max_height'] = $maxHeight;
        }

        $init['menubar'] = $this->shouldShowMenuBar();
        $init['plugins'] = implode(' ', $this->getPlugins());
        $init['toolbar'] = is_array($toolbar = $this->getToolbar()) ? implode(' ', $toolbar) : $toolbar;

        if ($this->canUploadImages()) {
            $init['images_upload_url'] = route('filament-tinymce.upload');
            $init['images_upload_credentials'] = true;
            $init['automatic_uploads'] = true;
            $init['images_reuse_filename'] = true;
        }

        return $init;
    }

    public function shouldShowMenuBar(): bool
    {
        return $this->evaluate($this->showMenuBar);
    }

    public function getMinHeight(): int
    {
        return $this->evaluate($this->minHeight);
    }

    public function getMaxHeight(): int
    {
        return $this->evaluate($this->maxHeight);
    }

    public function canUploadImages(): bool
    {
        return $this->evaluate($this->uploadImages);
    }

    public function getUploadDisk(): string
    {
        return $this->evaluate($this->uploadDisk);
    }

    public function getUploadDirectory(): string
    {
        return $this->evaluate($this->uploadDirectory);
    }

    public function getUploadMaxSize(): int
    {
        return $this->evaluate($this->uploadMaxSize);
    }
}
