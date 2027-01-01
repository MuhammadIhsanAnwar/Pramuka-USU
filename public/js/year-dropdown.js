(function () {
    'use strict';

    const selector = 'select.year-select-control';

    const decorate = (select) => {
        if (!(select instanceof HTMLSelectElement) || select.dataset.customYearDropdown === 'true') return;

        select.dataset.customYearDropdown = 'true';
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
        const wrapper = document.createElement('div');
        wrapper.className = 'year-dropdown';
        select.parentNode.insertBefore(wrapper, select);
        wrapper.append(select);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'year-dropdown__trigger';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-label', select.getAttribute('aria-label') || select.labels?.[0]?.textContent.trim() || 'Pilih tahun');
        button.innerHTML = '<span class="year-dropdown__value"></span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 7.5 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';

        const value = button.querySelector('.year-dropdown__value');
        const menu = document.createElement('div');
        menu.className = 'year-dropdown__menu';
        menu.hidden = true;
        menu.id = `${select.id || 'year-select'}-options-${Math.random().toString(36).slice(2, 8)}`;
        menu.setAttribute('role', 'listbox');
        button.setAttribute('aria-controls', menu.id);
        wrapper.append(button, menu);

        const isOpen = () => !menu.hidden;
        const close = (restoreFocus = false) => {
            menu.hidden = true;
            button.setAttribute('aria-expanded', 'false');
            if (restoreFocus) button.focus();
        };
        const open = () => {
            if (select.disabled) return;
            menu.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            menu.querySelector('[aria-selected="true"]')?.focus();
        };

        const refresh = () => {
            const selectedOption = select.options[select.selectedIndex];
            value.textContent = selectedOption?.textContent.trim() || 'Pilih tahun';
            button.disabled = select.disabled;
            menu.replaceChildren();

            Array.from(select.options).forEach((option) => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'year-dropdown__option';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', String(option === selectedOption));
                item.disabled = option.disabled;
                item.textContent = option.textContent.trim();
                item.addEventListener('click', () => {
                    select.value = option.value;
                    select.dispatchEvent(new Event('input', { bubbles: true }));
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    refresh();
                    close(true);
                });
                menu.append(item);
            });
        };

        button.addEventListener('click', () => isOpen() ? close() : open());
        button.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                open();
            }
        });
        menu.addEventListener('keydown', (event) => {
            const options = Array.from(menu.querySelectorAll('[role="option"]:not(:disabled)'));
            const current = options.indexOf(document.activeElement);

            if (event.key === 'Escape') {
                event.preventDefault();
                close(true);
            } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                const direction = event.key === 'ArrowDown' ? 1 : -1;
                options[(current + direction + options.length) % options.length]?.focus();
            } else if (event.key === 'Home') {
                event.preventDefault();
                options[0]?.focus();
            } else if (event.key === 'End') {
                event.preventDefault();
                options.at(-1)?.focus();
            }
        });
        select.addEventListener('change', refresh);
        document.addEventListener('click', (event) => {
            if (!wrapper.contains(event.target)) close();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen()) close(true);
        });

        const observer = new MutationObserver(refresh);
        observer.observe(select, { childList: true, subtree: true, attributes: true, attributeFilter: ['selected', 'disabled', 'value'] });
        refresh();
    };

    const scan = (root = document) => {
        if (root instanceof Element && root.matches(selector)) decorate(root);
        root.querySelectorAll?.(selector).forEach(decorate);
    };

    const initialize = () => {
        scan();
        new MutationObserver((mutations) => {
            mutations.forEach((mutation) => mutation.addedNodes.forEach((node) => {
                if (node instanceof Element) scan(node);
            }));
        }).observe(document.body, { childList: true, subtree: true });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, { once: true });
    } else {
        initialize();
    }
})();
