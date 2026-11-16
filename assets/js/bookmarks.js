/* ======================================================================
   LINUXORA — Bookmarks (client-side, localStorage)
   Works across the whole site: card stars, doc-page buttons, sidebar and
   topbar counters, plus the dedicated bookmarks page.
   ==================================================================== */

(function () {
    'use strict';

    var KEY = 'lx-bookmarks';

    function read() {
        try {
            var raw = localStorage.getItem(KEY);
            var arr = raw ? JSON.parse(raw) : [];
            return Array.isArray(arr) ? arr : [];
        } catch (e) { return []; }
    }

    function write(list) {
        try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) { /* ignore */ }
    }

    var LXBM = {
        list: read,
        has: function (name) { return read().indexOf(name) !== -1; },
        count: function () { return read().length; },
        add: function (name) {
            var l = read();
            if (l.indexOf(name) === -1) { l.push(name); write(l); }
            return l;
        },
        remove: function (name) {
            var l = read().filter(function (n) { return n !== name; });
            write(l);
            return l;
        },
        toggle: function (name) {
            return LXBM.has(name) ? LXBM.remove(name) : LXBM.add(name);
        },
        clear: function () { write([]); }
    };

    /* ------------------------------------------------------------------
       Paint the current state onto whatever the page shows
       ------------------------------------------------------------------ */
    function paint() {
        var saved = read();

        document.querySelectorAll('[data-bookmark]').forEach(function (btn) {
            var on = saved.indexOf(btn.dataset.bookmark) !== -1;
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        });

        var n = saved.length;
        [['#bm-count'], ['#sb-bm-count']].forEach(function (pair) {
            var el = document.querySelector(pair[0]);
            if (!el) { return; }
            el.textContent = n;
            if (el.id === 'sb-bm-count' || el.id === 'bm-count') { el.hidden = n === 0; }
        });

        /* Bookmarks page: show saved cards, hide the rest. */
        var bmGrid = document.getElementById('bm-grid');
        var bmEmpty = document.getElementById('bm-empty');
        if (bmGrid && bmEmpty) {
            var shown = 0;
            bmGrid.querySelectorAll('.cmd-card').forEach(function (card) {
                var name = card.querySelector('[data-bookmark]');
                var isSaved = name && saved.indexOf(name.dataset.bookmark) !== -1;
                card.style.display = isSaved ? '' : 'none';
                if (isSaved) { shown += 1; }
            });
            bmGrid.style.display = shown ? '' : 'none';
            bmEmpty.hidden = shown !== 0;
            var counter = document.querySelector('#bm-app .filter-count');
            if (counter) { counter.textContent = shown + ' bookmarked'; }
        }
    }

    /* ------------------------------------------------------------------
       Events
       ------------------------------------------------------------------ */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-bookmark]');
        if (!btn) { return; }
        e.preventDefault();
        e.stopPropagation();

        var name = btn.dataset.bookmark;
        LXBM.toggle(name);
        if (btn.getAttribute('aria-pressed') === 'false') {
            btn.classList.add('is-just-saved');
            setTimeout(function () { btn.classList.remove('is-just-saved'); }, 400);
        }
        paint();

        var clearAll = e.target.closest('#bm-clear');
        if (clearAll) { /* handled below */ }
    });

    var clearBtn = document.getElementById('bm-clear');
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            LXBM.clear();
            paint();
        });
    }

    /* Keep multiple tabs in sync. */
    window.addEventListener('storage', function (e) {
        if (e.key === KEY) { paint(); }
    });

    window.LXBM = LXBM;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', paint);
    } else {
        paint();
    }
})();
