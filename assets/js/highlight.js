/* ======================================================================
   LINUXORA — Shell syntax highlighter (vanilla, dependency-free)
   Colorizes command lines inside .t-cmd spans rendered by PHP.
   Exposed as window.LXHighlight so it can be re-run on dynamic content.
   ==================================================================== */

(function () {
    'use strict';

    function esc(s) {
        return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    /* Rules are tried in order against the remainder of the line. */
    var RULES = [
        { re: /^#.*/,                                     cls: 'tok-com'  },
        { re: /^"(?:[^"\\]|\\.)*"?/,                      cls: 'tok-str'  },
        { re: /^'[^']*'?/,                                cls: 'tok-str'  },
        { re: /^\$\{[^}]*\}/,                             cls: 'tok-var'  },
        { re: /^\$\([^\s]*/,                              cls: 'tok-var'  },
        { re: /^\$[A-Za-z_][A-Za-z0-9_]*|^\$[?#@!$*0-9]/, cls: 'tok-var'  },
        { re: /^\d*>>?&?\d*/,                             cls: 'tok-op'  },
        { re: /^&&|^\|\||^[|;&<>()]/,                     cls: 'tok-op'  },
        { re: /^--[A-Za-z0-9][A-Za-z0-9-]*/,              cls: 'tok-flag' },
        { re: /^-[A-Za-z][A-Za-z0-9]*/,                   cls: 'tok-flag' }
    ];

    var CMD_RE = /^[a-z][a-z0-9_.+@-]*$/i;

    function highlightLine(line) {
        var out = '';
        var i = 0;
        var expectCmd = true;

        while (i < line.length) {
            var ch = line[i];

            /* Whitespace passes through untouched. */
            if (/\s/.test(ch)) {
                out += ch;
                i += 1;
                continue;
            }

            var rest = line.slice(i);
            var matched = false;

            for (var r = 0; r < RULES.length; r++) {
                var m = rest.match(RULES[r].re);
                if (m) {
                    var word = m[0];
                    var cls = RULES[r].cls;

                    /* A flag/operator resets "next word is a command". */
                    if (cls === 'tok-op' || cls === 'tok-flag') {
                        expectCmd = cls === 'tok-op';
                    } else if (cls !== 'tok-com') {
                        expectCmd = false;
                    }

                    out += '<span class="' + cls + '">' + esc(word) + '</span>';
                    i += word.length;
                    matched = true;
                    break;
                }
            }

            if (!matched) {
                /* Plain word — consume up to the next whitespace. */
                var nxt = i;
                while (nxt < line.length && !/\s/.test(line[nxt])) { nxt += 1; }
                var plain = line.slice(i, nxt);

                if (expectCmd && CMD_RE.test(plain)) {
                    out += '<span class="tok-cmd">' + esc(plain) + '</span>';
                } else {
                    out += esc(plain);
                }
                expectCmd = false;
                i = nxt;
            }
        }
        return out;
    }

    function run(root) {
        var scope = root || document;
        var nodes = scope.querySelectorAll('.t-cmd');
        for (var i = 0; i < nodes.length; i++) {
            if (nodes[i].dataset.lxHl) { continue; }
            nodes[i].dataset.lxHl = '1';
            nodes[i].innerHTML = highlightLine(nodes[i].textContent);
        }
    }

    window.LXHighlight = { run: run, highlightLine: highlightLine };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { run(document); });
    } else {
        run(document);
    }
})();
