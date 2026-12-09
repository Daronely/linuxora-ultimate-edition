<div align="center">

<img src="assets/img/favicon.svg" width="86" alt="LINUXORA logo" />

# LINUXORA — Ultimate Edition

### The Ultimate Linux Command Encyclopedia

**212 commands · 377 real examples · 21 concept guides · zero dependencies**

[![Live Demo](https://img.shields.io/badge/Live_Demo-metora.ir%2Flinux-8b5cf6?style=for-the-badge&logo=firefox&logoColor=white)](https://metora.ir/linux/)
[![PHP 8+](https://img.shields.io/badge/PHP-8%2B-777bb4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![No Database](https://img.shields.io/badge/Database-None-22c55e?style=for-the-badge)](#)
[![No Framework](https://img.shields.io/badge/Framework-None-22c55e?style=for-the-badge)](#)
[![License: MIT](https://img.shields.io/badge/Code-MIT-facc15?style=for-the-badge)](LICENSE)
[![Content: CC BY 4.0](https://img.shields.io/badge/Content-CC_BY_4.0-38bdf8?style=for-the-badge)](https://creativecommons.org/licenses/by/4.0/)

*Upload one folder to any PHP host — that's the entire installation.*

</div>

---

![LINUXORA home page](docs/screenshots/home-dark.png)

## Why this exists

Man pages are complete but terse. Forum answers are context-specific. Tutorials
cover the same twenty commands. **LINUXORA Ultimate Edition** is the reference
its author wanted while learning: *every* command that matters, documented with
the same care, organized by what you're trying to do, and honest about mistakes,
dangers and distribution differences — from your first `ls` to namespaces and
cgroups.

No frameworks. No build step. No database. No CDN. No tracking. 263 generated
pages that run on the cheapest shared hosting you can find — or offline from a
USB stick.

---

## ✨ Features

<table>
<tr><td width="50%">

**📚 Complete content**
- **212 commands**, each with a 16-part page: overview, use cases, syntax,
  every important flag, worked examples *with expected terminal output*,
  common mistakes & fixes, warnings, distribution compatibility,
  related commands, official references
- **21 concept guides** — permissions, signals, regex, namespaces, cgroups,
  `/proc`, `/sys`, systemd units, SSH tunnels and more
- **20 categories / 70+ subcategories**, browsable from a live sidebar

**🔍 Search that actually works**
- Instant search palette — <kbd>Ctrl</kbd>+<kbd>K</kbd> anywhere, results as
  you type, keyboard navigation, grouped by commands / categories / guides
- Server-side search page that works with JavaScript disabled
- Weighted scoring (name ≫ tagline ≫ keywords), typo-tolerant tokenization

</td><td width="50%">

**🎨 Craft, not templates**
- Dark-first design with a real light theme (respects your choice, no flash)
- Hand-rolled design system: tokens, components, zero CSS frameworks
- Custom syntax highlighting, terminal blocks with realistic output
- Scroll-aware table of contents, smooth anchors, reading progress

**🧠 Smart UX details**
- Private bookmarks stored in `localStorage` — no account, no server
- Collapsible sidebar (icon rail), mobile drawer, fully responsive
- Visible scrollbars + edge fades so nothing is ever hidden below the fold
- Copy-buttons on every command and example, share links, print stylesheet
- Accessible: semantic landmarks, focus states, ARIA, reduced-motion support

</td></tr>
</table>

## 📸 Screenshots

| Command page | Instant search palette |
|:---:|:---:|
| ![Command page — grep](docs/screenshots/command-dark.png) | ![Search palette](docs/screenshots/palette.png) |

| Light theme | Category hub |
|:---:|:---:|
| ![Category page, light theme](docs/screenshots/category-light.png) | ![Home page](docs/screenshots/home-dark.png) |

## 📊 What's inside

| | |
|---|---|
| **Command pages** | 212 (`ls`, `grep`, `systemctl`, `iptables`, `strace`, …) |
| **Concept guides** | 21 (permissions, signals, regex, systemd, namespaces, …) |
| **Categories** | 20 / 70+ subcategories |
| **Practical examples** | 377, each with expected terminal output |
| **Generated pages** | 263, all interlinked (287 unique internal links, verified) |
| **Total size** | ~370 KB zipped — the whole encyclopedia |

## 🚀 Quick start

**Run it locally (no hosting needed):**

```bash
cd linuxora
php -S localhost:8000 router.php
# open http://localhost:8000
```

**Deploy on cPanel / any shared host:**

1. Upload the contents of this repository to a folder on your host
   (e.g. `public_html/linux/`) — via File Manager, FTP or git.
2. Make sure the domain serves **PHP 8.0 or newer** (default on every
   current cPanel).
3. Done. Clean URLs work out of the box via `.htaccess`; if your host has
   `mod_rewrite` disabled, flip one switch (`LX_PRETTY_URLS`) and every link
   keeps working.

No database. No composer. No environment variables. No compiled assets.

## 🎹 Keyboard shortcuts

| Keys | Action |
|---|---|
| <kbd>Ctrl</kbd> + <kbd>K</kbd> | Open the instant search palette |
| <kbd>/</kbd> | Open search (outside text fields) |
| <kbd>↑</kbd> <kbd>↓</kbd> | Move through palette results |
| <kbd>↵</kbd> | Open the selected result |
| <kbd>Esc</kbd> | Close palette / mobile drawer |

## 🏗️ Project structure

```
linuxora/
├── index.php                # Home page
├── command.php              # 212 command pages (via ?c=name)
├── category.php             # 20 category hubs
├── article.php              # 21 concept guides
├── search.php               # Server-side search (works without JS)
├── search-index.php         # JSON index powering the palette
├── bookmarks.php            # Local, private bookmarks
├── getting-started.php      # Beginner track
├── roadmap.php              # Learning roadmap
├── popular.php / recent.php # Discovery pages
├── about.php                # About + contact
├── sitemap.php              # Dynamic XML sitemap
├── router.php               # Router for `php -S` local preview
├── .htaccess                # Clean URLs, security headers, caching
├── includes/
│   ├── config.php           # ← the only file you should ever edit
│   ├── data.php             # The entire encyclopedia as PHP arrays
│   ├── functions.php        # Rendering & URL helpers
│   └── header / footer / sidebar / icons / bootstrap
└── assets/
    ├── css/                 # Design system (tokens → base → layout → components → pages)
    ├── js/                  # app, search palette, TOC scrollspy, bookmarks, highlighter
    └── img/                 # SVG logo & favicon
```

## ⚙️ Configuration

Everything lives in `includes/config.php`:

```php
define('LX_SITE_NAME',  'LINUXORA');
define('LX_EDITION',    'Ultimate Edition');
define('LX_PRETTY_URLS', true);   // false → ?c=cp style URLs, works anywhere
```

| Setting | Purpose |
|---|---|
| `LX_PRETTY_URLS` | `true` uses `/command/cp` (mod_rewrite); `false` uses `/command.php?c=cp` |
| `LX_ASSET_VER` | Cache-busting version for CSS/JS — bump it after edits |
| `LX_AUTHOR` / `LX_TELEGRAM` / `LX_PHONE` | Developer contact shown in the footer & About page |

## 🌐 Requirements

- **Server:** any host with PHP ≥ 8.0 (Apache + `mod_rewrite` recommended,
  nginx works with equivalent rewrites; the PHP built-in server works via
  `router.php`)
- **Browser:** any evergreen browser; the site is fully usable without
  JavaScript (search, navigation, themes all have server-side fallbacks)

## 📄 License

- **Code:** [MIT](LICENSE) — use it, fork it, ship it.
- **Content** (documentation text, examples): [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/)

---

<div align="center">

## 📬 Contact

**Designed, written & maintained by [@daronely](https://t.me/daronelydev)**

[![Telegram](https://img.shields.io/badge/Telegram-@daronelydev-26a5e4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/daronelydev)
[![Phone](https://img.shields.io/badge/Phone-0999_996_0295-22c55e?style=for-the-badge&logo=phone&logoColor=white)](tel:+989999960295)

Found a mistake? Want a command added? Need help deploying?
Message on Telegram — answers are usually same-day.

*If this project helped you, a ⭐ on GitHub makes the author's day.*

</div>
