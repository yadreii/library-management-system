document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-sidebar]');
    const scrim = document.querySelector('[data-sidebar-scrim]');
    const toggleSidebar = () => {
        sidebar?.classList.toggle('is-open');
        scrim?.classList.toggle('is-visible');
        document.body.classList.toggle('sidebar-open');
    };
    document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', toggleSidebar);
    scrim?.addEventListener('click', toggleSidebar);
    sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
        if (sidebar.classList.contains('is-open')) toggleSidebar();
    }));

    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm('Delete this book? This action cannot be undone.')) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-issue-autocomplete]').forEach((autocomplete) => {
        const input = autocomplete.querySelector('[data-issue-search]');
        const hidden = autocomplete.querySelector('input[type="hidden"]');
        const menu = autocomplete.querySelector('[data-issue-menu]');
        const endpoint = autocomplete.dataset.suggestionsUrl;
        const emptyMessage = autocomplete.dataset.emptyMessage || 'No matching records found';
        let debounceTimer;
        let requestController;
        let activeIndex = -1;

        const close = () => {
            menu.hidden = true;
            menu.innerHTML = '';
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            activeIndex = -1;
        };

        const render = (records) => {
            menu.innerHTML = '';
            if (!records.length) {
                menu.innerHTML = `<div class="issue-autocomplete-empty">${emptyMessage}</div>`;
                menu.hidden = false;
                input.setAttribute('aria-expanded', 'true');
                return;
            }

            records.forEach((record) => {
                const option = document.createElement('button');
                const isBook = Object.prototype.hasOwnProperty.call(record, 'title');
                option.type = 'button';
                option.className = 'issue-autocomplete-option';
                option.id = `${isBook ? 'book' : 'member'}-selection-${record.id}`;
                option.setAttribute('role', 'option');
                option.innerHTML = isBook
                    ? `<span class="issue-selection-cover">${record.cover_url ? `<img src="${record.cover_url}" alt="" loading="lazy">` : '<span>▥</span>'}</span><span class="issue-selection-copy"><strong></strong><small></small></span><span class="issue-selection-status">Available</span>`
                    : '<span class="issue-selection-avatar"></span><span class="issue-selection-copy"><strong></strong><small></small></span>';
                option.querySelector('strong').textContent = isBook ? record.title : `${record.member_number} — ${record.name}`;
                option.querySelector('small').textContent = isBook ? record.author : (record.email || record.phone || 'Active member');
                option.addEventListener('click', () => {
                    hidden.value = record.id;
                    input.value = isBook ? `${record.title} — ${record.author}` : `${record.member_number} — ${record.name}`;
                    close();
                });
                menu.appendChild(option);
            });
            menu.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        };

        const setActive = (index) => {
            const options = [...menu.querySelectorAll('[role="option"]')];
            if (!options.length) return;
            activeIndex = (index + options.length) % options.length;
            options.forEach((option, optionIndex) => option.classList.toggle('is-highlighted', optionIndex === activeIndex));
            options[activeIndex].scrollIntoView({ block: 'nearest' });
            input.setAttribute('aria-activedescendant', options[activeIndex].id);
        };

        const fetchSuggestions = async (term) => {
            requestController?.abort();
            requestController = new AbortController();
            try {
                const response = await fetch(`${endpoint}?q=${encodeURIComponent(term)}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: requestController.signal,
                });
                if (!response.ok) throw new Error('Suggestion request failed');
                const payload = await response.json();
                if (input.value.trim() === term) render(payload.data ?? []);
            } catch (error) {
                if (error.name !== 'AbortError') close();
            }
        };

        const scheduleSuggestions = (term) => {
            window.clearTimeout(debounceTimer);
            input.removeAttribute('aria-activedescendant');
            menu.innerHTML = '<div class="issue-autocomplete-loading">Searching...</div>';
            menu.hidden = false;
            input.setAttribute('aria-expanded', 'true');
            debounceTimer = window.setTimeout(() => fetchSuggestions(term), 160);
        };

        input.addEventListener('input', () => {
            hidden.value = '';
            const term = input.value.trim();
            scheduleSuggestions(term);
        });

        const openInitialSuggestions = () => {
            if (!input.value.trim() && menu.hidden) scheduleSuggestions('');
        };

        input.addEventListener('focus', openInitialSuggestions);
        input.addEventListener('click', openInitialSuggestions);

        input.addEventListener('keydown', (event) => {
            const options = menu.querySelectorAll('[role="option"]');
            if (event.key === 'ArrowDown' && options.length) { event.preventDefault(); setActive(activeIndex + 1); }
            if (event.key === 'ArrowUp' && options.length) { event.preventDefault(); setActive(activeIndex - 1); }
            if (event.key === 'Enter' && activeIndex >= 0 && options[activeIndex]) { event.preventDefault(); options[activeIndex].click(); }
            if (event.key === 'Escape') close();
        });

        document.addEventListener('click', (event) => {
            if (!autocomplete.contains(event.target)) close();
        });
    });

    const autocomplete = document.querySelector('[data-book-autocomplete]');
    if (!autocomplete) return;

    const input = autocomplete.querySelector('[data-autocomplete-input]');
    const menu = autocomplete.querySelector('[data-autocomplete-menu]');
    const endpoint = autocomplete.dataset.suggestionsUrl;
    let debounceTimer;
    let requestController;
    let activeIndex = -1;

    const closeSuggestions = () => {
        menu.hidden = true;
        menu.innerHTML = '';
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        activeIndex = -1;
    };

    const setActiveSuggestion = (index) => {
        const options = [...menu.querySelectorAll('[role="option"]')];
        if (!options.length) return;
        activeIndex = (index + options.length) % options.length;
        options.forEach((option, optionIndex) => option.classList.toggle('is-highlighted', optionIndex === activeIndex));
        options[activeIndex].scrollIntoView({ block: 'nearest' });
        input.setAttribute('aria-activedescendant', options[activeIndex].id);
    };

    const renderSuggestions = (books) => {
        menu.innerHTML = '';
        if (!books.length) {
            menu.innerHTML = '<div class="autocomplete-empty">No matching books found</div>';
            menu.hidden = false;
            input.setAttribute('aria-expanded', 'true');
            return;
        }

        books.forEach((book) => {
            const option = document.createElement('a');
            option.className = 'autocomplete-option';
            option.href = book.url;
            option.id = `book-suggestion-${book.id}`;
            option.setAttribute('role', 'option');
            option.dataset.bookId = book.id;
            option.innerHTML = `<span class="autocomplete-cover">${book.cover_url ? `<img src="${book.cover_url}" alt="" loading="lazy">` : '<span class="autocomplete-cover-placeholder">&#9635;</span>'}</span><span class="autocomplete-copy"><strong></strong><small></small></span><span class="autocomplete-status ${book.is_available ? 'is-available' : 'is-unavailable'}">${book.is_available ? 'Available' : 'Borrowed'}</span>`;
            option.querySelector('strong').textContent = book.title;
            option.querySelector('small').textContent = book.author;
            menu.appendChild(option);
        });
        menu.hidden = false;
        input.setAttribute('aria-expanded', 'true');
    };

    const fetchSuggestions = async (term) => {
        requestController?.abort();
        requestController = new AbortController();
        try {
            const response = await fetch(`${endpoint}?q=${encodeURIComponent(term)}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: requestController.signal,
            });
            if (!response.ok) throw new Error('Suggestion request failed');
            const payload = await response.json();
            if (input.value.trim() === term) renderSuggestions(payload.data ?? []);
        } catch (error) {
            if (error.name !== 'AbortError') closeSuggestions();
        }
    };

    input.addEventListener('input', () => {
        const term = input.value.trim();
        window.clearTimeout(debounceTimer);
        input.removeAttribute('aria-activedescendant');
        if (!term) {
            closeSuggestions();
            if (new URLSearchParams(window.location.search).has('search')) window.location.href = autocomplete.action;
            return;
        }
        debounceTimer = window.setTimeout(() => fetchSuggestions(term), 160);
    });

    input.addEventListener('keydown', (event) => {
        const options = menu.querySelectorAll('[role="option"]');
        if (event.key === 'ArrowDown' && options.length) { event.preventDefault(); setActiveSuggestion(activeIndex + 1); }
        if (event.key === 'ArrowUp' && options.length) { event.preventDefault(); setActiveSuggestion(activeIndex - 1); }
        if (event.key === 'Enter' && activeIndex >= 0 && options[activeIndex]) { event.preventDefault(); options[activeIndex].click(); }
        if (event.key === 'Escape') closeSuggestions();
    });

    document.addEventListener('click', (event) => {
        if (!autocomplete.contains(event.target)) closeSuggestions();
    });
});

