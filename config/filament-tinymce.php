<?php

declare(strict_types=1);

return [

    'api_key' => env('TINYMCE_API_KEY', ''),

    'cloud_channel' => env('TINYMCE_CLOUD_CHANNEL', '6'),

    'show_menu_bar' => false,

    'min_height' => 256,

    'max_height' => 0,

    'plugins' => [
        'advlist',
        'anchor',
        'autolink',
        'autoresize',
        'autosave',
        'charmap',
        'code',
        'codesample',
        'directionality',
        'emoticons',
        'fullscreen',
        'help',
        'image',
        'insertdatetime',
        'link',
        'lists',
        'media',
        'pagebreak',
        'preview',
        'quickbars',
        'searchreplace',
        'table',
        'visualblocks',
        'visualchars',
        'wordcount',
    ],

    'toolbar' => [
        'undo redo restoredraft | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent | removeformat',
        'blocks fontfamily fontsize | forecolor backcolor | bullist numlist | link image media table | code fullscreen preview',
    ],

    'init' => [
        'branding' => false,
        'promotion' => false,
        'browser_spellcheck' => true,
        'contextmenu' => false,
        'paste_as_text' => true,
        'autosave_interval' => '20s',
        'autosave_retention' => '30m',
        'autosave_restore_when_empty' => false,
        'image_caption' => true,
        'image_advtab' => true,
        'image_class_list' => [
            ['title' => 'None', 'value' => ''],
            ['title' => 'Responsive', 'value' => 'img-fluid'],
        ],
        'content_style' => 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif; font-size: 14px; line-height: 1.6; }',
        'mobile' => [
            'menubar' => false,
            'plugins' => 'autosave lists link image',
            'toolbar' => 'undo bold italic styles link image',
        ],
    ],

    'upload_images' => [
        'enabled' => false,
        'disk' => 'public',
        'folder' => 'images',
        'max_size' => 2048,
    ],

    'profiles' => [
        'simple' => [
            'plugins' => ['lists', 'link', 'code'],
            'toolbar' => 'bold italic underline | bullist numlist | link',
            'show_menu_bar' => false,
            'min_height' => 200,
        ],
        'standard' => [
            'plugins' => ['lists', 'link', 'image', 'media', 'table', 'code', 'wordcount', 'autoresize'],
            'toolbar' => 'undo redo | styles | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image media table | code',
            'show_menu_bar' => false,
        ],
        'full' => [
            'plugins' => null,
            'toolbar' => null,
            'show_menu_bar' => true,
        ],
    ],

];
