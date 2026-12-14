<h1 align="center">LINUXORA</h1>

<p align="center">A Linux command reference with worked examples and expected output.<br />212 commands · 377 examples · 21 guides · Self-hosted PHP</p>

<p align="center"><a href="https://metora.ir/linux/">Open the reference</a> &nbsp; · &nbsp; <a href="#quick-start">Run locally</a> &nbsp; · &nbsp; <a href="#shortcuts">Keyboard shortcuts</a> &nbsp; · &nbsp; <a href="LICENSE">License</a></p>

<p align="center"><a href="docs/screenshots/home-dark.png"><img src="docs/screenshots/home-dark.png" width="100%" alt="Linuxora search, categories and an example terminal on the home page" /></a></p>

## Learn a command in context

Press <kbd>Ctrl</kbd> + <kbd>K</kbd> and look up `grep`. Start with the command’s purpose, compare its switches, then check a worked example against its expected terminal output. Bookmark the page to find it again in this browser.

| Search palette | Inside the grep reference |
| :---: | :---: |
| ![Search palette](docs/screenshots/palette.png) | ![Inside the grep reference](docs/screenshots/command-dark.png) |

<details>
<summary><strong>Browse categories in light mode</strong></summary>

![Category page in light mode](docs/screenshots/category-light.png)

</details>

## Quick start

**Run it locally (no hosting needed):**

```bash
git clone https://github.com/Daronely/linuxora-ultimate-edition.git
cd linuxora-ultimate-edition
php -S 127.0.0.1:3030 router.php
```

Open [the local home page](http://127.0.0.1:3030/) or go straight to [grep](http://127.0.0.1:3030/command/grep). No database or JavaScript build step is required.

**Deploy on cPanel or a shared host**

1. Upload the contents of this repository to a folder on your host
   (e.g. `public_html/linux/`) — via File Manager, FTP or git.
2. Make sure the domain serves **PHP 8.0 or newer** (default on every
   current cPanel).
3. Done. Clean URLs work out of the box via `.htaccess`; if your host has
   `mod_rewrite` disabled, flip one switch (`LX_PRETTY_URLS`) and every link
   keeps working.

The site reads PHP content files directly and ships its CSS and JavaScript with the source.

<a name="shortcuts"></a>

## Keyboard shortcuts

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
