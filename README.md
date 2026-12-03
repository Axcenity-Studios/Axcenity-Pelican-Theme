# Axcenity Pelican Theme

The [Axcenity Hub](https://github.com/Axcenity-Studios/Axcenity-Hub)'s look for [Pelican Panel](https://pelican.dev), packaged as a Pelican theme plugin. It is the source of the theme running on Axcenity's panel, published under the GNU AGPL so that everyone who uses that panel can get it (AGPL-3.0, section 13).

## What it changes

While the theme is picked (Admin > Settings, or each user's profile):

- **Colours:** the Hub's neutral greys (page `#171717`, panels `#1E1E1E`), its one blue accent (`#19A0FF`) and its status colours.
- **Type:** Inter for text, Plus Jakarta Sans for headings, JetBrains Mono for micro-labels, all served by the panel itself (no font CDN).
- **Background:** the Hub's 24 px dot grid and its lava-lamp glow (`resources/js/ambient.js`), which stays still under reduced motion.
- **Glass:** sections, tables, stat cards, the console and the server cards are translucent with a 12 px blur and a hairline edge.
- **Console:** JetBrains Mono at 1.4 line height on a clear background, unless the user picked another console font. `resources/js/console.js` adjusts only those options on the Terminal the console page creates; Pelican's console template isn't copied.

Always, picked or not:

- **Server cards:** the server list's cards are replaced (`resources/views/livewire/server-entry*.blade.php`) with a status pill, labelled CPU, memory and disk meters and the address. They keep Pelican's behaviour: they poll every 15 s, open the console on click or Enter, open it in a new tab on middle-click, and have the power menu.
- **Source link:** a "Theme source (AGPL-3.0)" link in the footer, pointing here.

Pelican's own files are never edited. Everything is done through the plugin API: render hooks, theme colours, and templates found before the panel's own.

## Install

Requires Pelican Panel **1.0.0-rc.4**. `plugin.json` pins that version because the card templates copy that version's markup. On another version the panel leaves the plugin off; check the templates against it before raising `panel_version`.

```bash
cd /var/www/pelican
sudo cp -r /path/to/this/repo/axcenity plugins/axcenity
sudo mkdir -p storage/app/public/axcenity/fonts
sudo cp /path/to/this/repo/assets/fonts/* storage/app/public/axcenity/fonts/
sudo chown -R www-data:www-data plugins/axcenity storage/app/public/axcenity
sudo -u www-data php artisan p:plugin:install axcenity
sudo -u www-data php artisan optimize:clear
```

Then pick **Axcenity** as the default theme under Admin > Settings.

The panel serves the fonts from `/storage/axcenity/fonts` (Pelican's `public/storage` link). The server cards' fallback icon is a CSS mask of `/storage/axcenity/mark-white.png`. That image is Axcenity's brand mark and isn't part of this repository (see below), so put your own there or leave it out.

## Licence

- **Code** (everything under `axcenity/`): GNU Affero General Public License v3.0 only. See [LICENSE](LICENSE). Pelican Panel is AGPL-3.0 too.
- **Fonts** (`assets/fonts/`): Inter, Plus Jakarta Sans and JetBrains Mono, each under the SIL Open Font License 1.1, whose text sits beside them. They are not covered by the AGPL.
- **Branding:** the Axcenity name, logo, mark and favicon are not licensed here. They're set in the panel's own settings (name, logo, favicon) and aren't in this repository.
