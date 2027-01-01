(function () {
    'use strict';

    const uploadSelector = '[data-archive-file-upload]';
    const valueSelector = '.archive-file-names .fi-fo-key-value-table tbody tr td:nth-child(2) input';

    const cleanLabel = (value) => (value || '').replace(/\s+/g, ' ').trim();

    const syncPreviewNames = (upload) => {
        const editor = upload.closest('form')?.querySelector('.archive-file-names')
            || document.querySelector('.archive-file-names');
        const valueInputs = editor ? Array.from(editor.querySelectorAll(valueSelector)) : [];
        const usedTargets = new Set();
        const items = Array.from(upload.querySelectorAll('.filepond--item'));

        items.forEach((item, index) => {
            const info = item.querySelector('.filepond--file-info-main');
            if (!info) return;

            let nameInput = info.querySelector('.archive-file-name-input');
            const visibleName = cleanLabel(nameInput?.value || info.childNodes[info.childNodes.length - 1]?.textContent || info.textContent);
            let target = nameInput?.__archiveNameTarget || null;

            if (target?.isConnected) {
                usedTargets.add(target);
            } else {
                target = valueInputs.find((field) => !usedTargets.has(field) && cleanLabel(field.value) === visibleName)
                    || valueInputs.find((field) => !usedTargets.has(field));
                if (target) usedTargets.add(target);
            }

            if (!nameInput) {
                nameInput = document.createElement('input');
                nameInput.type = 'text';
                nameInput.className = 'archive-file-name-input';
                nameInput.autocomplete = 'off';
                nameInput.maxLength = 180;
                nameInput.setAttribute('aria-label', 'Nama berkas pada pratinjau');
                nameInput.placeholder = 'Beri nama berkas';

                Array.from(info.childNodes).forEach((node) => {
                    if (node.nodeType === Node.TEXT_NODE) node.remove();
                });
                info.append(nameInput);
            }

            nameInput.__archiveNameTarget = target;
            const currentName = cleanLabel(target?.value) || visibleName || `Berkas ${index + 1}`;
            if (document.activeElement !== nameInput && nameInput.value !== currentName) nameInput.value = currentName;

            if (!nameInput.dataset.archiveNameBound) {
                nameInput.dataset.archiveNameBound = 'true';
                nameInput.addEventListener('input', () => {
                    const linkedInput = nameInput.__archiveNameTarget;
                    if (!linkedInput) return;
                    linkedInput.value = nameInput.value;
                    linkedInput.dispatchEvent(new Event('input', { bubbles: true }));
                    linkedInput.dispatchEvent(new Event('change', { bubbles: true }));
                });
            }
        });
    };

    const initialize = (scope = document) => {
        scope.querySelectorAll(uploadSelector).forEach((upload) => {
            if (upload.dataset.archiveNameObserverReady) return;
            upload.dataset.archiveNameObserverReady = 'true';

            const form = upload.closest('form') || upload.parentElement;
            const observer = new MutationObserver(() => window.requestAnimationFrame(() => syncPreviewNames(upload)));
            observer.observe(form, { childList: true, subtree: true });
            window.setTimeout(() => syncPreviewNames(upload), 150);
        });
    };

    initialize();
    document.addEventListener('livewire:navigated', () => initialize());
    new MutationObserver(() => initialize()).observe(document.documentElement, { childList: true, subtree: true });
})();
