<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="tinymceEditor({
            state: $wire.$entangle('{{ $getStatePath() }}'),
            statePath: '{{ $getStatePath() }}',
            placeholder: @js($getPlaceholder()),
            isDisabled: @js($isDisabled()),
            isReadOnly: @js($isReadOnly()),
            apiKey: @js($getApiKey()),
            cloudChannel: @js($getCloudChannel()),
            init: @js($getInit()),
            isDarkMode: document.documentElement.classList.contains('dark'),
        })"
        x-on:theme-changed.window="handleThemeChange($event.detail)"
        wire:ignore
        {{ $getExtraAlpineAttributeBag() }}
    >
        <textarea
            x-ref="tinymce"
            id="{{ $getId() }}"
            placeholder="{{ $getPlaceholder() }}"
            @disabled($isDisabled())
            @readonly($isReadOnly())
            {{ $getExtraInputAttributeBag() }}
        ></textarea>
    </div>
</x-dynamic-component>