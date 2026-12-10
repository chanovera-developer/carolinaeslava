(function () {
    'use strict';

    function initializeRichEditors(root) {
        const richTextareas = root.querySelectorAll('[data-homepage-rich-editor]');
        if (!richTextareas.length) return;

        if (!window.wp || !window.wp.editor || typeof window.wp.editor.initialize !== 'function') {
            console.error('The WordPress rich-text editor is unavailable.');
            return;
        }

        richTextareas.forEach(function (textarea) {
            if (textarea.dataset.homepageEditorInitialized) return;

            window.wp.editor.initialize(textarea.id, {
                tinymce: { wpautop: true },
                quicktags: true,
                mediaButtons: false
            });
            textarea.dataset.homepageEditorInitialized = 'true';
        });
    }

    function initializeHomepageTabs() {
        document.querySelectorAll('[data-homepage-tabs]').forEach(function (container) {
            const tabs = Array.from(container.querySelectorAll('[data-homepage-tab]'));
            const panels = Array.from(container.querySelectorAll('[data-homepage-panel]'));
            if (!tabs.length || !panels.length) return;

            function activateTab(tab, focus) {
                tabs.forEach(function (candidate) {
                    const isActive = candidate === tab;
                    const panel = panels.find(function (item) {
                        return item.dataset.homepagePanel === candidate.dataset.homepageTab;
                    });

                    candidate.classList.toggle('nav-tab-active', isActive);
                    candidate.setAttribute('aria-selected', String(isActive));
                    candidate.tabIndex = isActive ? 0 : -1;
                    if (panel) panel.hidden = !isActive;
                });

                if (focus) tab.focus();
            }

            container.addEventListener('click', function (event) {
                const target = event.target;
                if (!(target instanceof Element)) return;

                const tab = target.closest('[data-homepage-tab]');
                if (tab && container.contains(tab)) activateTab(tab, false);
            });

            container.addEventListener('keydown', function (event) {
                const currentIndex = tabs.indexOf(event.target);
                if (currentIndex === -1) return;

                let nextIndex;
                if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                    nextIndex = (currentIndex + 1) % tabs.length;
                } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                    nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = tabs.length - 1;
                } else {
                    return;
                }

                event.preventDefault();
                activateTab(tabs[nextIndex], true);
            });

            activateTab(tabs[0], false);
        });
    }

    function initializeHomepageFields() {
        initializeRichEditors(document);
        initializeHomepageTabs();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeHomepageFields);
    } else {
        initializeHomepageFields();
    }

    document.addEventListener('click', function (event) {
        const target = event.target;
        if (!(target instanceof Element)) return;

        const addButton = target.closest('[data-homepage-repeater-add]');
        if (addButton) {
            const repeater = addButton.closest('[data-homepage-repeater]');
            const template = repeater.querySelector('[data-homepage-repeater-template]');
            const rows = repeater.querySelector('[data-homepage-repeater-items]');
            const index = repeater.dataset.nextIndex;
            const fragment = template.content.cloneNode(true);

            fragment.querySelectorAll('[id], [for], [name], [data-target]').forEach(function (element) {
                ['id', 'for', 'name', 'data-target'].forEach(function (attribute) {
                    if (element.hasAttribute(attribute)) {
                        element.setAttribute(attribute, element.getAttribute(attribute).split('__INDEX__').join(index));
                    }
                });
            });

            rows.append(fragment);
            repeater.dataset.nextIndex = String(Number(index) + 1);
            const newRow = rows.lastElementChild;
            if (newRow) {
                initializeRichEditors(newRow);
                const firstField = newRow.querySelector('input:not([type="hidden"]), textarea');
                if (firstField) firstField.focus();
            }
            return;
        }

        const removeButton = target.closest('[data-homepage-repeater-remove]');
        if (removeButton) {
            const row = removeButton.closest('[data-homepage-repeater-row]');
            if (row) {
                row.querySelectorAll('[data-homepage-rich-editor]').forEach(function (textarea) {
                    if (window.wp && window.wp.editor && typeof window.wp.editor.remove === 'function') {
                        window.wp.editor.remove(textarea.id);
                    }
                });
                row.remove();
            }
            return;
        }

        const imageButton = target.closest('[data-homepage-image-select]');
        if (imageButton) {
            const input = document.getElementById(imageButton.dataset.target);
            if (!input || !window.wp || !window.wp.media) return;

            const frame = window.wp.media({
                title: 'Seleccionar imagen',
                button: { text: 'Usar esta imagen' },
                library: { type: 'image' },
                multiple: false
            });

            frame.on('select', function () {
                const attachment = frame.state().get('selection').first().toJSON();
                input.value = attachment.url;
                input.dispatchEvent(new Event('change', { bubbles: true }));

                const field = imageButton.closest('.ce-homepage-field');
                let preview = field.querySelector('.ce-homepage-image-preview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.className = 'ce-homepage-image-preview';
                    preview.alt = '';
                    preview.loading = 'lazy';
                    field.append(preview);
                }
                preview.src = attachment.url;
            });

            frame.open();
        }
    });
})();
