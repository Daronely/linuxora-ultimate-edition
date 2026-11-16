/* ======================================================================
   LINUXORA — Right-hand table of contents
   Generated from section headings; scrollspy highlights the active section.
   Anchor ids live on the section containers (.doc-section, .cat-group,
   .example, .stage), so each heading resolves its target via closest('[id]').
   ==================================================================== */

(function () {
    'use strict';

    var page = document.querySelector('.page.has-toc');
    if (!page) { return; }

    var content = page.querySelector('.page-content') || page;
    var toc = page.querySelector('.toc');
    if (!toc || !content) { return; }

    /* Collect headings that belong to an anchorable section. */
    var heads = Array.prototype.slice.call(content.querySelectorAll('h2, h3')).filter(function (h) {
        if (h.closest('.toc') || h.closest('.terminal')) { return false; }
        var target = h.closest('[id]');
        return !!(target && target !== content && target.id);
    });

    /* De-duplicate: several headings may share one section anchor. */
    var seen = {};
    heads = heads.filter(function (h) {
        var id = h.closest('[id]').id;
        if (seen[id]) { return false; }
        seen[id] = true;
        return true;
    });

    if (!heads.length) { return; }

    var list = document.createElement('ul');
    var links = [];

    heads.forEach(function (h) {
        var li = document.createElement('li');
        var a = document.createElement('a');
        var target = h.closest('[id]');
        a.href = '#' + target.id;
        a.textContent = h.textContent;
        a.className = h.tagName === 'H3' ? 'lvl-3' : 'lvl-2';
        li.appendChild(a);
        list.appendChild(li);
        links.push({ link: a, section: target });
    });

    toc.appendChild(list);

    /* Edge fades: same affordance as the sidebar — long TOCs must look
       scrollable. Only the scroll container drives them. */
    (function () {
        if (getComputedStyle(toc).overflowY !== 'auto') { return; }

        var fadeTop = document.createElement('div');
        var fadeBot = document.createElement('div');
        fadeTop.className = 'toc-fade toc-fade-top';
        fadeBot.className = 'toc-fade toc-fade-bot';
        fadeTop.setAttribute('aria-hidden', 'true');
        fadeBot.setAttribute('aria-hidden', 'true');
        toc.appendChild(fadeTop);
        toc.appendChild(fadeBot);

        var update = function () {
            fadeTop.classList.toggle('is-on', toc.scrollTop > 6);
            fadeBot.classList.toggle('is-on', toc.scrollTop + toc.clientHeight < toc.scrollHeight - 6);
        };

        toc.addEventListener('scroll', function () {
            window.requestAnimationFrame(update);
        }, { passive: true });
        window.addEventListener('resize', update);
        update();
    })();

    /* Scrollspy: highlight the section currently in view. */
    if (!('IntersectionObserver' in window)) { return; }

    var spy = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) { return; }
            links.forEach(function (l) { l.link.classList.remove('is-active'); });
            var match = links.filter(function (l) { return l.section === entry.target; })[0];
            if (match) { match.link.classList.add('is-active'); }
        });
    }, { rootMargin: '-80px 0px -68% 0px', threshold: 0 });

    links.forEach(function (l) { spy.observe(l.section); });
})();
