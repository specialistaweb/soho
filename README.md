# Soho - opening hours (`soho`)

Publishes opening hours: normal hours per weekday, special openings, closures and holidays.
The short view shows today's status ("we are open 08:30-12:30 / 15:00-19:00", "closed today")
and the reopening date; the list view shows all current and future periods.

* TYPO3 13.4 LTS and 14.3 LTS, PHP 8.2 – 8.5
* Works with any site package (Bootstrap Package not required)

## Records

Create the records in a folder (List module):

| Record | Use |
|---|---|
| Normal opening hours | Period with morning and afternoon hours for each weekday. For continuous opening fill in only *Morning from* and *Afternoon to*. |
| Special opening | Days with different hours (also on a holiday). Without hours the day is shown as closed. |
| Closure | Days when you are closed (inventory, holidays of the shop, …). |
| Holiday | Public holidays; can be shared by all plugins (setting *Holiday pages*). |

Priority for a day: special opening > holiday > closure > normal hours.

## Plugin

Content element *Opening hours (soho)* (wizard tab *Plugins*):

* **Display mode**: *Today (short)* or *Full list*.
* **Pages with the opening hours records**: folder(s) with the records (empty = current page).
* Date format, time format, alert email and *Simulate date* (for tests) can be set per plugin.

## Installation

1. `composer require specialistaweb/soho` or upload the extension in the Extension Manager.
2. Site sets: add **Soho - opening hours** to the site. Without site sets: include the static template
   **Soho - opening hours**.
3. Update the database schema.
4. Upgrading from version 8: run the upgrade wizard **soho: migrate the opening hours plugin to its own
   content type** (Upgrade module or `vendor/bin/typo3 upgrade:run sohoPluginToContentType`).

## Settings

Site settings or TypoScript constants `plugin.tx_soho_fesoho.settings.*`:

| Setting | Default | |
|---|---|---|
| `cssFile` | `EXT:soho/Resources/Public/Css/soho.css` | loaded only on pages with the plugin; empty = no CSS |
| `listPagePid` | | page with the full list (link of the short view); empty = same page |
| `holidayPid` | | comma separated pages whose holidays are shown by every plugin |
| `emailNotification` | | alert address when no normal opening hours are available |
| `dateFormat` | `EEEE d MMMM` | ICU pattern (`EEEE d MMMM y`, `dd.MM.yyyy`) or strftime of version 8 (`%A %e %B`); names follow the site language |
| `timeFormat` | `H:i` | PHP date format (`g:i A`) |
| `displayClosedMessage` | `1` | short view: "closed today" |
| `displayReopenDate` | `1` | short view: reopening date |
| `displayMode` | `1` | first day of the week: `1` Monday, `0` Sunday |
| `reopenLookahead` | `92` | days searched for the reopening date |

The colours of the CSS are custom properties (`--soho-open`, `--soho-closed`, `--soho-box`, …) on `.soho`.

## Performance

* The plugin is **cached**. The page cache expires at midnight and is flushed automatically when a
  soho record is created, changed or deleted (cache tags `tx_soho_domain_model_*`).
* On a cache miss: 4 small database queries (one per table, only current records, indexed),
  no Extbase object mapping.
* No JavaScript: the periods of the list open and close with `<details>`; the CSS (3 KB) is loaded
  only where the plugin is shown.

## Upgrading from 8.x

* Records, fields and plugin settings are kept. The plugin mode (list/short) is kept.
* Run the upgrade wizard (plugin `list_type` → content type `soho_fesoho`, required by TYPO3 v14).
* **Closures and holidays are read only from the plugin's storage pages** (version 8 read them from
  every page of the installation). Shared holidays: set `holidayPid`.
* Templates were rewritten (`Templates/Normal/Index.html`, partials `Normal/Short.html`, `Normal/List.html`)
  without Bootstrap 3 JavaScript; old class names (`tx_soho-*`) are kept.
* The alert email uses a lock file in `var/soho/` instead of `uploads/tx_soho/`.
* A special opening without hours now counts as a closed day for the reopening date.

## License

GPL-2.0-or-later
