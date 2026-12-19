(function () {
    'use strict';

    var root = document.documentElement;
    var body = document.body;

    function onReady(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    /* ---------------------------------------------------------------------
       Theme
       --------------------------------------------------------------------- */
    function currentTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme, persist) {
        root.setAttribute('data-theme', theme);
        var label = theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
        document.querySelectorAll('.theme-toggle').forEach(function (btn) {
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        });
        if (persist) {
            try {
                localStorage.setItem('theme', theme);
            } catch (e) {}
        }
    }

    function initTheme() {
        applyTheme(currentTheme(), false);
        document.querySelectorAll('.theme-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
            });
        });
    }

    /* ---------------------------------------------------------------------
       Reader mode
       --------------------------------------------------------------------- */
    function applyReader(enabled, persist) {
        body.classList.toggle('reader-mode', enabled);
        var btn = document.getElementById('reader-toggle');
        if (btn) {
            btn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
            btn.setAttribute('title', enabled ? 'Exit reader mode' : 'Reader mode');
        }
        if (persist) {
            try {
                localStorage.setItem('reader', enabled ? '1' : '0');
            } catch (e) {}
        }
    }

    function initReader() {
        var reader = false;
        try {
            reader = localStorage.getItem('reader') === '1';
        } catch (e) {}
        applyReader(reader, false);
        var btn = document.getElementById('reader-toggle');
        if (btn) {
            btn.addEventListener('click', function () {
                applyReader(!body.classList.contains('reader-mode'), true);
            });
        }
    }

    /* ---------------------------------------------------------------------
       Mobile navigation drawer (public)
       --------------------------------------------------------------------- */
    var navController = null;

    function initMobileNav() {
        var toggle = document.getElementById('mobile-explorer-toggle');
        var sidebar = document.getElementById('sidebar-left');
        var overlay = document.getElementById('sidebar-overlay');

        if (!toggle || !sidebar || !overlay) {
            return;
        }

        function openNav() {
            body.classList.add('nav-open');
            overlay.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            var firstLink = sidebar.querySelector('.explorer-link');
            if (firstLink) {
                firstLink.focus({ preventScroll: true });
            }
        }

        function closeNav(restoreFocus) {
            if (!body.classList.contains('nav-open')) {
                return;
            }
            body.classList.remove('nav-open');
            overlay.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            if (restoreFocus) {
                toggle.focus({ preventScroll: true });
            }
        }

        toggle.addEventListener('click', function () {
            if (body.classList.contains('nav-open')) {
                closeNav(true);
            } else {
                openNav();
            }
        });
        overlay.addEventListener('click', function () {
            closeNav(true);
        });

        sidebar.addEventListener('click', function (event) {
            var link = event.target.closest ? event.target.closest('a.explorer-link') : null;
            if (link && window.matchMedia('(max-width: 800px)').matches) {
                closeNav(false);
            }
        });

        navController = { open: openNav, close: closeNav };
    }

    /* ---------------------------------------------------------------------
       Explorer folder toggles
       --------------------------------------------------------------------- */
    function initExplorer() {
        document.querySelectorAll('.explorer-caret').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var row = btn.closest('.explorer-row');
                var children = row ? row.nextElementSibling : null;
                if (!children || !children.classList.contains('explorer-children')) {
                    return;
                }
                var expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                children.hidden = expanded;
            });
        });
    }

    /* ---------------------------------------------------------------------
       Admin mobile drawer
       --------------------------------------------------------------------- */
    var adminNav = null;

    function initAdminNav() {
        var toggle = document.getElementById('admin-menu-button');
        var closeBtn = document.getElementById('admin-sidebar-close');
        var overlay = document.getElementById('admin-overlay');
        var sidebar = document.getElementById('admin-sidebar');

        if (!toggle || !overlay || !sidebar) {
            return;
        }

        function openNav() {
            body.classList.add('admin-nav-open');
            overlay.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            var firstLink = sidebar.querySelector('.admin-nav-link');
            if (firstLink && window.matchMedia('(max-width: 920px)').matches) {
                firstLink.focus({ preventScroll: true });
            }
        }

        function closeNav(restoreFocus) {
            if (!body.classList.contains('admin-nav-open')) {
                return;
            }
            body.classList.remove('admin-nav-open');
            overlay.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            if (restoreFocus) {
                toggle.focus({ preventScroll: true });
            }
        }

        toggle.addEventListener('click', function () {
            if (body.classList.contains('admin-nav-open')) {
                closeNav(true);
            } else {
                openNav();
            }
        });
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                closeNav(true);
            });
        }
        overlay.addEventListener('click', function () {
            closeNav(true);
        });
        sidebar.addEventListener('click', function (event) {
            var link = event.target.closest ? event.target.closest('a') : null;
            if (link && window.matchMedia('(max-width: 920px)').matches) {
                closeNav(false);
            }
        });

        adminNav = { close: closeNav, open: openNav };
    }

    /* ---------------------------------------------------------------------
       Search modal
       --------------------------------------------------------------------- */
    var searchController = null;

    function initSearch() {
        var modal = document.getElementById('search-modal');
        var dialog = modal ? modal.querySelector('.search-dialog') : null;
        var input = document.getElementById('search-input');
        var resultsEl = document.getElementById('search-results');
        var closeBtn = document.getElementById('search-close');
        var triggers = Array.prototype.slice.call(document.querySelectorAll('[data-search-open]'));

        if (!modal || !dialog || !input || !resultsEl) {
            return;
        }

        var searchUrl = body.getAttribute('data-search-url') || '/api/search';
        var debounceTimer = null;
        var abortController = null;
        var results = [];
        var selectedIndex = -1;
        var lastFocused = null;
        var requestSeq = 0;

        function isOpen() {
            return !modal.hidden;
        }

        function clearResults() {
            while (resultsEl.firstChild) {
                resultsEl.removeChild(resultsEl.firstChild);
            }
            results = [];
            selectedIndex = -1;
            input.removeAttribute('aria-activedescendant');
        }

        function showMessage(message, className) {
            clearResults();
            var p = document.createElement('p');
            p.className = className || 'search-empty';
            p.textContent = message;
            resultsEl.appendChild(p);
        }

        function updateSelection(nextIndex, scroll) {
            var links = resultsEl.querySelectorAll('.search-result');
            if (!links.length || results.length === 0) {
                selectedIndex = -1;
                input.removeAttribute('aria-activedescendant');
                return;
            }
            if (nextIndex < 0) {
                nextIndex = results.length - 1;
            }
            if (nextIndex >= results.length) {
                nextIndex = 0;
            }
            selectedIndex = nextIndex;
            links.forEach(function (link, index) {
                var active = index === selectedIndex;
                link.classList.toggle('is-selected', active);
                link.setAttribute('aria-selected', active ? 'true' : 'false');
                if (active) {
                    input.setAttribute('aria-activedescendant', link.id);
                    if (scroll) {
                        link.scrollIntoView({ block: 'nearest' });
                    }
                }
            });
        }

        function renderResults(payload) {
            clearResults();
            var items = Array.isArray(payload.results) ? payload.results : [];
            if (!items.length) {
                showMessage('No results for “' + (payload.query || input.value.trim()) + '”. Try a broader term.');
                return;
            }

            items.forEach(function (item, index) {
                results.push(item);
                var link = document.createElement('a');
                link.className = 'search-result';
                link.href = item.url || '#';
                link.id = 'search-result-' + index;
                link.setAttribute('role', 'option');
                link.setAttribute('aria-selected', 'false');

                var type = document.createElement('span');
                type.className = 'search-result-type';
                type.textContent = item.type || 'Page';

                var title = document.createElement('span');
                title.className = 'search-result-title';
                title.textContent = item.title || 'Untitled';

                var meta = document.createElement('span');
                meta.className = 'search-result-meta';
                meta.textContent = item.meta || '';

                var excerpt = document.createElement('span');
                excerpt.className = 'search-result-excerpt';
                excerpt.textContent = item.excerpt || '';

                link.appendChild(type);
                link.appendChild(title);
                link.appendChild(meta);
                link.appendChild(excerpt);
                link.addEventListener('mousemove', function () {
                    if (selectedIndex !== index) {
                        updateSelection(index, false);
                    }
                });
                link.addEventListener('click', function () {
                    closeSearch(false);
                });
                resultsEl.appendChild(link);
            });

            updateSelection(0, false);
        }

        function runSearch() {
            var query = input.value.trim();
            clearTimeout(debounceTimer);
            if (query.length === 0) {
                if (abortController) {
                    abortController.abort();
                }
                showMessage('Type to search projects, writing, pages, experience, education and skills.');
                return;
            }
            if (query.length < 2) {
                if (abortController) {
                    abortController.abort();
                }
                showMessage('Keep typing — enter at least two characters.');
                return;
            }

            if (abortController) {
                abortController.abort();
            }
            abortController = typeof AbortController !== 'undefined' ? new AbortController() : null;
            var seq = ++requestSeq;
            var options = {
                method: 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            };
            if (abortController) {
                options.signal = abortController.signal;
            }

            showMessage('Searching…');

            fetch(searchUrl + '?q=' + encodeURIComponent(query), options)
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Search failed with status ' + response.status + '.');
                    }
                    return response.json();
                })
                .then(function (payload) {
                    if (seq !== requestSeq || !isOpen()) {
                        return;
                    }
                    renderResults(payload || { results: [] });
                })
                .catch(function (error) {
                    if (error && error.name === 'AbortError') {
                        return;
                    }
                    if (seq !== requestSeq || !isOpen()) {
                        return;
                    }
                    showMessage('Search is unavailable right now. Please try again.', 'search-empty');
                });
        }

        function scheduleSearch() {
            clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(runSearch, 160);
        }

        function openSearch() {
            if (navController) {
                navController.close(false);
            }
            if (adminNav) {
                adminNav.close(false);
            }
            if (isOpen()) {
                input.focus();
                input.select();
                return;
            }
            lastFocused = document.activeElement;
            modal.hidden = false;
            body.classList.add('search-open');
            triggers.forEach(function (trigger) {
                trigger.setAttribute('aria-expanded', 'true');
            });
            input.focus();
            input.select();
            if (input.value.trim().length >= 2) {
                runSearch();
            } else {
                showMessage('Type to search projects, writing, pages, experience, education and skills.');
            }
        }

        function closeSearch(restoreFocus) {
            if (!isOpen()) {
                return;
            }
            clearTimeout(debounceTimer);
            requestSeq++;
            if (abortController) {
                abortController.abort();
                abortController = null;
            }
            modal.hidden = true;
            body.classList.remove('search-open');
            triggers.forEach(function (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            });
            if (restoreFocus !== false && lastFocused && typeof lastFocused.focus === 'function') {
                lastFocused.focus({ preventScroll: true });
            }
        }

        triggers.forEach(function (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
            trigger.addEventListener('click', function (event) {
                event.preventDefault();
                openSearch();
            });
        });
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                closeSearch(true);
            });
        }
        modal.addEventListener('mousedown', function (event) {
            if (event.target === modal) {
                closeSearch(true);
            }
        });
        input.addEventListener('input', scheduleSearch);
        input.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                if (results.length) {
                    updateSelection(selectedIndex + 1, true);
                }
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                if (results.length) {
                    updateSelection(selectedIndex - 1, true);
                }
            } else if (event.key === 'Enter') {
                if (results.length && selectedIndex >= 0 && results[selectedIndex]) {
                    event.preventDefault();
                    var target = results[selectedIndex];
                    closeSearch(false);
                    window.location.href = target.url || '#';
                }
            } else if (event.key === 'Escape') {
                event.preventDefault();
                closeSearch(true);
            }
        });

        // Basic focus trap inside the dialog.
        dialog.addEventListener('keydown', function (event) {
            if (event.key !== 'Tab' || !isOpen()) {
                return;
            }
            var focusable = Array.prototype.slice.call(
                dialog.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])')
            ).filter(function (el) {
                return el.offsetParent !== null;
            });
            if (!focusable.length) {
                return;
            }
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        searchController = { open: openSearch, close: closeSearch };
    }

    function initGlobalKeys() {
        document.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && !event.altKey && (event.key === 'k' || event.key === 'K')) {
                event.preventDefault();
                if (searchController) {
                    searchController.open();
                }
                return;
            }
            if (event.key === 'Escape') {
                if (searchController && !document.getElementById('search-modal').hidden) {
                    event.preventDefault();
                    searchController.close(true);
                    return;
                }
                if (navController) {
                    navController.close(true);
                }
                if (adminNav) {
                    adminNav.close(true);
                }
            }
        });
    }

    /* ---------------------------------------------------------------------
       Table of contents scrollspy
       --------------------------------------------------------------------- */
    function initToc() {
        var links = Array.prototype.slice.call(document.querySelectorAll('.toc-item a[data-toc-link]'));
        if (!links.length) {
            return;
        }
        var entries = [];
        links.forEach(function (link) {
            var id = link.getAttribute('data-toc-link');
            var target = id ? document.getElementById(id) : null;
            if (target) {
                entries.push({ link: link, target: target });
            }
        });
        if (!entries.length) {
            return;
        }

        var ticking = false;

        function setActive(activeLink) {
            links.forEach(function (link) {
                link.classList.toggle('is-active', link === activeLink);
            });
        }

        function update() {
            ticking = false;
            var offset = 140;
            var current = entries[0];
            for (var i = 0; i < entries.length; i++) {
                if (entries[i].target.getBoundingClientRect().top <= offset) {
                    current = entries[i];
                } else {
                    break;
                }
            }
            var nearBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 8);
            if (nearBottom) {
                current = entries[entries.length - 1];
            }
            setActive(current.link);
        }

        function requestUpdate() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }

        links.forEach(function (link) {
            link.addEventListener('click', function () {
                setActive(link);
            });
        });

        window.addEventListener('scroll', requestUpdate, { passive: true });
        window.addEventListener('resize', requestUpdate);
        update();
    }

    /* ---------------------------------------------------------------------
       Back to top
       --------------------------------------------------------------------- */
    function initBackToTop() {
        var btn = document.getElementById('back-to-top');
        if (!btn) {
            return;
        }
        var ticking = false;

        function update() {
            ticking = false;
            var show = window.scrollY > 560;
            btn.hidden = !show;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });

        btn.addEventListener('click', function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
            var main = document.getElementById('main-content');
            if (main) {
                main.setAttribute('tabindex', '-1');
                main.focus({ preventScroll: true });
            }
        });

        update();
    }

    /* ---------------------------------------------------------------------
       Delete confirmations
       --------------------------------------------------------------------- */
    function initConfirmations() {
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form || form.nodeName !== 'FORM') {
                return;
            }
            var message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        }, true);

        document.addEventListener('click', function (event) {
            var link = event.target.closest ? event.target.closest('a[data-confirm]') : null;
            if (!link) {
                return;
            }
            var message = link.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    }

    /* ---------------------------------------------------------------------
       Markdown editor
       --------------------------------------------------------------------- */
    function initMarkdownEditors() {
        var editors = Array.prototype.slice.call(document.querySelectorAll('[data-md-editor]'));
        if (!editors.length) {
            return;
        }

        var previewUrl = body.getAttribute('data-preview-url') || '';

        function getToken(textarea) {
            var meta = document.querySelector('meta[name="csrf-token"]');
            if (meta && meta.getAttribute('content')) {
                return meta.getAttribute('content');
            }
            var form = textarea.closest('form');
            var field = form ? form.querySelector('input[name="_token"]') : null;
            return field ? field.value : '';
        }

        editors.forEach(function (editor) {
            var textarea = editor.querySelector('[data-md-input]');
            var preview = editor.querySelector('[data-md-preview]');
            var tabs = Array.prototype.slice.call(editor.querySelectorAll('[data-md-tab]'));
            var panes = Array.prototype.slice.call(editor.querySelectorAll('[data-md-pane]'));
            var tools = Array.prototype.slice.call(editor.querySelectorAll('[data-md-before]'));

            if (!textarea || !preview) {
                return;
            }

            var dirty = true;
            var loaded = false;
            var loading = false;
            var seq = 0;
            var previewTimer = null;
            var activeTab = 'write';

            function setPreviewMessage(message, className) {
                while (preview.firstChild) {
                    preview.removeChild(preview.firstChild);
                }
                var p = document.createElement('p');
                p.className = className || 'md-preview-empty';
                p.textContent = message;
                preview.appendChild(p);
            }

            function renderPreview() {
                var mySeq = ++seq;
                if (!previewUrl) {
                    setPreviewMessage('Preview is not available.', 'md-preview-empty');
                    return;
                }
                if (loaded && !dirty && !loading) {
                    return;
                }
                loading = true;
                setPreviewMessage('Rendering preview…', 'md-preview-empty');

                var params = new URLSearchParams();
                params.append('_token', getToken(textarea));
                params.append('markdown', textarea.value);

                fetch(previewUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: params.toString()
                })
                    .then(function (response) {
                        return response.json().then(function (data) {
                            if (!response.ok) {
                                throw new Error(data && data.error ? data.error : 'Preview failed.');
                            }
                            return data;
                        });
                    })
                    .then(function (data) {
                        if (mySeq !== seq) {
                            return;
                        }
                        loading = false;
                        loaded = true;
                        dirty = textarea.value.trim() !== '' ? false : true;
                        var html = data && typeof data.html === 'string' ? data.html : '';
                        if (html.trim() === '') {
                            setPreviewMessage('Nothing to preview yet.', 'md-preview-empty');
                        } else {
                            // Server-rendered Markdown escapes raw HTML and sanitises URLs.
                            preview.innerHTML = html;
                        }
                    })
                    .catch(function (error) {
                        if (mySeq !== seq) {
                            return;
                        }
                        loading = false;
                        setPreviewMessage(error && error.message ? error.message : 'Could not render preview.', 'md-preview-empty');
                    });
            }

            function switchTab(name) {
                activeTab = name;
                tabs.forEach(function (tab) {
                    var active = tab.getAttribute('data-md-tab') === name;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panes.forEach(function (pane) {
                    pane.hidden = pane.getAttribute('data-md-pane') !== name;
                });
                if (name === 'preview') {
                    renderPreview();
                } else {
                    textarea.focus();
                }
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var name = tab.getAttribute('data-md-tab');
                    if (name) {
                        switchTab(name);
                    }
                });
            });

            textarea.addEventListener('input', function () {
                dirty = true;
                loaded = false;
                if (activeTab === 'preview') {
                    clearTimeout(previewTimer);
                    previewTimer = window.setTimeout(renderPreview, 380);
                }
            });

            tools.forEach(function (tool) {
                tool.addEventListener('click', function () {
                    var before = tool.getAttribute('data-md-before') || '';
                    var after = tool.getAttribute('data-md-after') || '';
                    var start = textarea.selectionStart;
                    var end = textarea.selectionEnd;
                    var selected = textarea.value.slice(start, end);
                    var replacement = before + selected + after;
                    textarea.focus();
                    if (typeof textarea.setRangeText === 'function') {
                        textarea.setRangeText(replacement, start, end, 'end');
                    } else {
                        textarea.value = textarea.value.slice(0, start) + replacement + textarea.value.slice(end);
                    }
                    var caret = selected === ''
                        ? start + before.length
                        : start + replacement.length;
                    textarea.setSelectionRange(caret, caret);
                    textarea.dispatchEvent(new Event('input', { bubbles: true }));
                });
            });

            // Prevent Enter in single-line toolbar context from accidentally submitting.
            editor.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' && event.target.classList.contains('md-tool')) {
                    event.preventDefault();
                }
            });
        });
    }

    /* ---------------------------------------------------------------------
       Media library copy URL
       --------------------------------------------------------------------- */
    function initCopyButtons() {
        var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-copy]'));
        if (!buttons.length) {
            return;
        }

        function fallbackCopy(text) {
            var area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.top = '-1000px';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            var ok = false;
            try {
                ok = document.execCommand('copy');
            } catch (e) {
                ok = false;
            }
            document.body.removeChild(area);
            return ok;
        }

        buttons.forEach(function (btn) {
            var timer = null;
            btn.addEventListener('click', function () {
                var text = btn.getAttribute('data-copy') || '';
                var label = btn.getAttribute('data-original-label') || btn.textContent;
                btn.setAttribute('data-original-label', label);

                function done(success) {
                    btn.textContent = success ? 'Copied' : 'Copy failed';
                    clearTimeout(timer);
                    timer = window.setTimeout(function () {
                        btn.textContent = label;
                    }, 1600);
                }

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(function () {
                        done(true);
                    }).catch(function () {
                        done(fallbackCopy(text));
                    });
                } else {
                    done(fallbackCopy(text));
                }
            });
        });
    }

    /* ---------------------------------------------------------------------
       Auto slug helper for admin forms
       --------------------------------------------------------------------- */
    function slugify(value) {
        var text = String(value || '').trim();
        if (text.normalize) {
            text = text.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }
        return text
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function initAutoSlug() {
        var forms = Array.prototype.slice.call(document.querySelectorAll('form'));
        forms.forEach(function (form) {
            var title = form.querySelector('input[name="title"]');
            var slug = form.querySelector('input[name="slug"]');
            if (!title || !slug) {
                return;
            }
            var auto = slug.value.trim() === '';
            if (!auto) {
                return;
            }
            title.addEventListener('input', function () {
                if (auto) {
                    slug.value = slugify(title.value);
                }
            });
            slug.addEventListener('input', function () {
                auto = slug.value.trim() === '';
            });
        });
    }

    /* ---------------------------------------------------------------------
       Boot
       --------------------------------------------------------------------- */
    onReady(function () {
        initTheme();
        initReader();
        initMobileNav();
        initExplorer();
        initAdminNav();
        initSearch();
        initGlobalKeys();
        initToc();
        initBackToTop();
        initConfirmations();
        initMarkdownEditors();
        initCopyButtons();
        initAutoSlug();
    });
})();
