export default function tinymceEditor({
    state,
    statePath,
    placeholder,
    isDisabled,
    isReadOnly,
    apiKey,
    cloudChannel,
    init,
    isDarkMode,
}) {
    return {
        editor: null,
        state: state,
        statePath: statePath,
        isInitialized: false,
        isDarkMode: isDarkMode,

        async init() {
            await this.initTinymce();

            this.$watch('state', (value) => {
                if (this.editor && value !== this.editor.getContent()) {
                    this.editor.setContent(value || '');
                }
            });

            this.$watch('isDarkMode', () => {
                this.updateTheme();
            });

            window.addEventListener('beforeunload', () => {
                if (this.editor) {
                    this.editor.destroy();
                }
            });
        },

        async initTinymce() {
            const editorConfig = {
                target: this.$refs.tinymce,
                ...init,
                skin: this.isDarkMode ? 'oxide-dark' : 'oxide',
                content_css: this.isDarkMode ? 'dark' : 'default',
                placeholder: placeholder || '',
                readonly: isReadOnly,
                setup: (editor) => {
                    this.editor = editor;

                    editor.on('init', () => {
                        this.isInitialized = true;
                        if (this.state) {
                            editor.setContent(this.state);
                        }
                        if (isDisabled || isReadOnly) {
                            editor.mode.set('readonly');
                        }
                    });

                    editor.on('change keyup', () => {
                        this.state = editor.getContent();
                    });

                    editor.on('OpenWindow', (e) => {
                        const dialog = e.dialog;
                        if (this.isDarkMode) {
                            setTimeout(() => {
                                const iframe = dialog.getEl().querySelector('iframe');
                                if (iframe && iframe.contentDocument) {
                                    iframe.contentDocument.documentElement.classList.add('dark');
                                }
                            }, 100);
                        }
                    });

                    editor.on('blur', () => {
                        this.$dispatch('blur');
                    });

                    editor.on('focus', () => {
                        this.$dispatch('focus');
                    });

                    if (init.setup) {
                        init.setup(editor);
                    }
                },
            };

            if (apiKey) {
                window.tinymce.init({
                    ...editorConfig,
                    api_key: apiKey,
                });
            } else {
                if (!window.tinymce) {
                    console.error('TinyMCE is not loaded. Please provide an API key or load TinyMCE manually.');
                    return;
                }
                window.tinymce.init(editorConfig);
            }
        },

        handleThemeChange(theme) {
            this.isDarkMode = theme === 'dark';
        },

        updateTheme() {
            if (this.editor && this.isInitialized) {
                this.editor.destroy();
                this.initTinymce();
            }
        },

        destroy() {
            if (this.editor) {
                this.editor.destroy();
                this.editor = null;
            }
        },
    };
}