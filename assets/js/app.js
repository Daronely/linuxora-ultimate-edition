/* ======================================================================
   LINUXORA — Core app behaviour
   Theme, sidebar (rail + drawer), accordions, copy/share, scroll-to-top,
   reveal-on-scroll, hero terminal typing, client-side card filtering.
   ==================================================================== */

(function () {
    'use strict';

    var doc = document.documentElement;
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Enable scroll-reveal only when motion is welcome. */
    if (!reducedMotion) { doc.classList.add('anim'); }

    function $(sel, ctx) { return (ctx || document).querySelector(sel); }
    function $$(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

    /* ------------------------------------------------------------------
       Theme
       ------------------------------------------------------------------ */
    var themeBtn = $('#theme-toggle');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            var next = doc.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            doc.setAttribute('data-theme', next);
            try { localStorage.setItem('lx-theme', next); } catch (e) { /* ignore */ }
        });
    }

    /* ------------------------------------------------------------------
       Sidebar: desktop rail collapse
       ------------------------------------------------------------------ */
    var sbCollapse = $('#sb-collapse');
    if (sbCollapse) {
        sbCollapse.addEventListener('click', function () {
            var collapsed = doc.getAttribute('data-sb') === 'collapsed';
            if (collapsed) {
                doc.removeAttribute('data-sb');
                try { localStorage.setItem('lx-sidebar', 'open'); } catch (e) { /* ignore */ }
            } else {
                doc.setAttribute('data-sb', 'collapsed');
                try { localStorage.setItem('lx-sidebar', 'collapsed'); } catch (e) { /* ignore */ }
            }
        });
    }

    /* ------------------------------------------------------------------
       Sidebar: mobile drawer
       ------------------------------------------------------------------ */
    var menuBtn = $('#menu-btn');
    var scrim = $('#scrim');
    var sidebar = $('#sidebar');

    function closeDrawer() {
        document.body.classList.remove('nav-open');
        if (menuBtn) { menuBtn.setAttribute('aria-expanded', 'false'); }
        if (scrim) { scrim.hidden = true; }
    }

    if (menuBtn && scrim && sidebar) {
        menuBtn.addEventListener('click', function () {
            var open = document.body.classList.toggle('nav-open');
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            scrim.hidden = !open;
        });
        scrim.addEventListener('click', closeDrawer);
        sidebar.addEventListener('click', function (e) {
            /* Close the drawer after following any normal nav link. */
            if (e.target.closest('a')) { closeDrawer(); }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.body.classList.contains('nav-open')) {
            closeDrawer();
        }
    });

    /* ------------------------------------------------------------------
       Sidebar: scroll affordances
       The category list is taller than most viewports. The scrollbar is
       styled to be clearly visible; edge fades signal more content, and
       reveal() brings the active/open category into view.
       ------------------------------------------------------------------ */
    var sbNav = document.querySelector('.sb-nav');
    var sbReveal = function () { /* replaced below when the nav exists */ };

    if (sbNav) {
        var fadeTop = document.querySelector('.sb-fade-top');
        var fadeBot = document.querySelector('.sb-fade-bot');

        var updateFades = function () {
            if (fadeTop) { fadeTop.classList.toggle('is-on', sbNav.scrollTop > 6); }
            if (fadeBot) { fadeBot.classList.toggle('is-on', sbNav.scrollTop + sbNav.clientHeight < sbNav.scrollHeight - 6); }
        };

        /* Scroll the minimal distance so `el` is fully visible in the nav. */
        sbReveal = function (el) {
            if (!el) { return; }
            var pad = 12;
            var r = el.getBoundingClientRect();
            var nr = sbNav.getBoundingClientRect();
            var target = sbNav.scrollTop;

            if (r.top < nr.top + pad) {
                target -= (nr.top + pad - r.top);            /* align top edge */
            } else if (r.bottom > nr.bottom - pad) {
                target += (r.bottom - nr.bottom + pad);      /* align bottom edge */
            } else {
                return; /* already fully visible */
            }

            sbNav.scrollTo({
                top: Math.max(0, target),
                behavior: reducedMotion ? 'auto' : 'smooth'
            });
        };

        sbNav.addEventListener('scroll', function () {
            window.requestAnimationFrame(updateFades);
        }, { passive: true });
        window.addEventListener('resize', updateFades);
        updateFades();

        /* Reveal the category of the page you landed on. */
        var sbActive = sbNav.querySelector('.sb-cat.is-active .sb-cat-toggle') || sbNav.querySelector('a.is-active');
        if (sbActive && sbNav.scrollHeight > sbNav.clientHeight + 8) {
            sbReveal(sbActive);
        }
    }

    /* ------------------------------------------------------------------
       Sidebar: category accordions
       ------------------------------------------------------------------ */
    $$('.sb-cat-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var li = btn.closest('.sb-cat');
            var open = li.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            /* Bring the freshly opened category (with its sub-links) into view. */
            if (open && sbNav) { setTimeout(function () { sbReveal(li); }, 40); }
        });
    });

    /* ------------------------------------------------------------------
       Copy & share buttons (event delegation)
       ------------------------------------------------------------------ */
    function copyText(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text);
        }
        /* Legacy fallback for non-secure contexts. */
        return new Promise(function (resolve, reject) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
            document.body.appendChild(ta);
            ta.select();
            try {
                document.execCommand('copy') ? resolve() : reject();
            } catch (err) {
                reject(err);
            } finally {
                ta.remove();
            }
        });
    }

    document.addEventListener('click', function (e) {
        var copyBtn = e.target.closest('.copy-btn');
        if (copyBtn) {
            e.preventDefault();
            copyText(copyBtn.dataset.copy || '').then(function () {
                copyBtn.classList.add('is-copied');
                setTimeout(function () { copyBtn.classList.remove('is-copied'); }, 1300);
            });
            return;
        }

        var shareBtn = e.target.closest('[data-share]');
        if (shareBtn) {
            e.preventDefault();
            copyText(shareBtn.dataset.share).then(function () {
                var label = shareBtn.querySelector('span:not(.icon)');
                var old = label ? label.textContent : '';
                if (label) { label.textContent = 'Copied!'; }
                shareBtn.style.color = 'var(--green)';
                setTimeout(function () {
                    if (label) { label.textContent = old; }
                    shareBtn.style.color = '';
                }, 1300);
            });
        }
    });

    /* ------------------------------------------------------------------
       Scroll-to-top
       ------------------------------------------------------------------ */
    var scrolltop = $('#scrolltop');
    if (scrolltop) {
        var onScroll = function () {
            scrolltop.classList.toggle('is-visible', window.scrollY > 700);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        scrolltop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
        });
    }

    /* ------------------------------------------------------------------
       Reveal-on-scroll
       ------------------------------------------------------------------ */
    if (doc.classList.contains('anim') && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -6% 0px', threshold: 0.02 });
        $$('.reveal').forEach(function (el) { io.observe(el); });
    } else {
        $$('.reveal').forEach(function (el) { el.classList.add('in'); });
    }

    /* ------------------------------------------------------------------
       Client-side card filtering (category / bookmarks / listing pages)
       ------------------------------------------------------------------ */
    $$('[data-filter]').forEach(function (input) {
        var target = document.getElementById(input.dataset.filter);
        if (!target) { return; }
        var cards = $$('.cmd-card, .related-card', target);
        var count = $('.filter-count');

        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var visible = 0;
            cards.forEach(function (card) {
                var match = !q || (card.dataset.name || '').indexOf(q) !== -1;
                card.style.display = match ? '' : 'none';
                if (match) { visible += 1; }
            });
            /* Hide group sections that became empty (category pages). */
            $$('.cat-group', target).forEach(function (group) {
                var any = $$('.cmd-card', group).some(function (c) { return c.style.display !== 'none'; });
                group.style.display = any ? '' : 'none';
            });
            if (count) {
                count.textContent = q ? visible + ' of ' + cards.length + ' commands' : cards.length + ' commands';
            }
        });
    });

    /* ------------------------------------------------------------------
       Hero terminal — typewriter replay
       The server renders the finished terminal; we replay it line by line.
       ------------------------------------------------------------------ */
    var heroTerm = document.getElementById('hero-terminal');
    if (heroTerm && !reducedMotion) {
        var body = heroTerm.querySelector('.terminal-body code');
        var lines = Array.prototype.slice.call(body.children);
        var stored = lines.map(function (l) {
            return {
                isCmd: !!l.querySelector('.t-cmd'),
                html: l.innerHTML,
                text: l.querySelector('.t-cmd') ? l.querySelector('.t-cmd').textContent : null
            };
        });

        body.innerHTML = '';
        var caret = document.createElement('span');
        caret.className = 't-caret';

        var li = 0;
        function nextLine() {
            if (li >= stored.length) {
                var prompt = document.createElement('span');
                prompt.className = 't-line';
                prompt.innerHTML = '<span class="t-prompt">$</span> ';
                prompt.appendChild(caret);
                body.appendChild(prompt);
                return;
            }
            var item = stored[li];
            li += 1;

            if (!item.isCmd) {
                var out = document.createElement('span');
                out.className = 't-line t-out';
                out.innerHTML = item.html;
                body.appendChild(out);
                setTimeout(nextLine, 120);
                return;
            }

            var line = document.createElement('span');
            line.className = 't-line';
            var promptEl = document.createElement('span');
            promptEl.className = 't-prompt';
            promptEl.textContent = '$';
            var cmdEl = document.createElement('span');
            cmdEl.className = 't-cmd';
            line.appendChild(promptEl);
            line.appendChild(document.createTextNode(' '));
            line.appendChild(cmdEl);
            line.appendChild(caret);
            body.appendChild(line);

            var ci = 0;
            (function typeChar() {
                if (ci < item.text.length) {
                    cmdEl.textContent = item.text.slice(0, ci + 1);
                    ci += 1;
                    setTimeout(typeChar, 16 + Math.random() * 26);
                } else {
                    if (window.LXHighlight) { cmdEl.innerHTML = window.LXHighlight.highlightLine(item.text); }
                    line.removeChild(caret);
                    setTimeout(nextLine, 340);
                }
            })();
        }
        /* Start once the terminal scrolls into view. */
        if ('IntersectionObserver' in window) {
            var hio = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) {
                    hio.disconnect();
                    setTimeout(nextLine, 350);
                }
            }, { threshold: 0.3 });
            hio.observe(heroTerm);
        } else {
            setTimeout(nextLine, 350);
        }
    }

    /* ------------------------------------------------------------------
       Footer year
       ------------------------------------------------------------------ */
    $$('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
