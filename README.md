# KIscore for WordPress

See which AI crawlers read your pages and which AI assistants send you visitors.
The plugin reports requests from your WordPress server without adding scripts or cookies.

**WordPress 6.0+ · PHP 7.4+ · KIscore account**

[Set up tracking](#setup) · [Einrichtung auf Deutsch](#schnellstart) · [Troubleshooting](#troubleshooting)

## Setup

### 1. Download the plugin

Select your project in KIscore and open [Settings → Traffic tracking](https://toolkit.kiscore.ai/dashboard/integration).
Choose **WordPress** and download `kiscore.zip`. Keep the setup guide open.

### 2. Install and activate

In WordPress, open **Plugins → Add Plugin → Upload Plugin**. Choose the ZIP,
install it and activate **KIscore**.

### 3. Connect WordPress

Copy the connection key from the KIscore setup guide. Paste it under
**Settings → KIscore** in WordPress, save and click **Check connection**.
The check verifies that KIscore accepts a request for this site. It sends
no visitor data and creates no analytics entry.

### 4. Verify tracking

On a staging site connected to a test project, open a page in a browser and
append the following to its URL. If the URL already has a query, start with `&`.

```text
?utm_source=chatgpt.com&utm_campaign=kiscore-integration-test
```

This test counts as a ChatGPT visit in [Analytics → AI referrals](https://toolkit.kiscore.ai/dashboard/ai-referrals).
The same visitor counts once per day and source. Crawler requests appear
separately in [Analytics → AI crawlers](https://toolkit.kiscore.ai/dashboard/crawlers).

## Schnellstart

1. Öffne in KIscore das passende Projekt und lade unter [Einstellungen → Traffic-Tracking](https://toolkit.kiscore.ai/dashboard/integration) → **WordPress** die Datei `kiscore.zip` herunter.
2. Wähle in WordPress **Plugins → Plugin hinzufügen → Plugin hochladen**. Installiere das ZIP und aktiviere das Plugin.
3. Speichere den Verbindungsschlüssel aus KIscore unter **Einstellungen → KIscore**. Klicke auf **Verbindung prüfen**. Dabei entsteht kein Besuch in Analytics.
4. Öffne auf einer Testwebsite im Browser eine Seite mit `?utm_source=chatgpt.com&utm_campaign=kiscore-integration-test`.
   Bei vorhandenen Parametern beginne mit `&`. Der Aufruf zählt unter **Analytics → KI-Verweise** als ChatGPT-Besuch, einmal je Besucher, Tag und Quelle. Crawler findest du unter **Analytics → KI-Crawler**.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Connection rejected | Copy the complete key for the correct site and check whether the plan includes AI traffic analytics. |
| Connection works, visits missing | A page cache or CDN can serve requests before WordPress runs. See the [cache instructions](readme.txt). |
| Several visitors counted as one | Check the IP header supplied by your reverse proxy. |
| No delivery status | Some servers send reports without waiting for the response. Use **Check connection** to request a fresh API response. |

### Proxies and private configuration

The plugin reads `CF-Connecting-IP` automatically. Behind Cloudflare, restrict
origin access to Cloudflare so that visitors cannot supply this header
directly. For another proxy, name a header that it overwrites with a single
visitor IP. For example, if your proxy sets `X-Real-IP`, use this in
`wp-config.php`.

```php
define( 'KISCORE_CLIENT_IP_HEADER', 'X-Real-IP' );
```

You can manage `KISCORE_CONNECTION_KEY` in `wp-config.php` or the server
environment. A key supplied there makes the WordPress field read-only.
Legacy `KISCORE_SITE_ID` and `KISCORE_TRACKING_SECRET` values still work.
Use `KISCORE_API_ENDPOINT` to point a development site at a local collector.

## How it works

- `template_redirect` (priority 20, after canonical redirects) decides whether
  the request is a frontend page view: GET, HTML, no admin/REST/AJAX/cron/feed/
  robots/preview, no browser fetch or prefetch (`Sec-Fetch-Mode`,
  `Sec-Purpose`), and a single valid visitor IP.
- The report runs on `shutdown`. On PHP-FPM and LiteSpeed the page is handed
  to the visitor first (`fastcgi_finish_request`); elsewhere delivery does
  not wait for the API response. Redirect responses are not reported.
- Sent: path plus `utm_*` parameters, user agent, referrer, visitor IP. The
  secret travels in `X-Kiscore-Tracking-Secret`. Redirects are refused.
- The settings page shows the last API answer (stored when it changes, at most
  hourly otherwise, only when the runtime can read it after finishing the page)
  and offers a connection check that sends no visitor data and waits for a real answer.

## Development

```bash
composer install
composer test          # unit tests (Page_View)
composer test:php74    # syntax and unit tests on PHP 7.4, the minimum (Docker)
composer lint          # WordPress coding standards and PHP 7.4 compatibility (PHPCompatibilityWP)
composer test:e2e      # real WordPress in Docker: Apache/mod_php and nginx/PHP-FPM
composer build         # dist/kiscore.zip
```

The e2e stack (`tests/e2e/docker-compose.yml`) keeps running after a test run
and is reachable at http://localhost:8091 (Apache) and http://localhost:8092
(PHP-FPM); the test admin is defined in `tests/e2e/run.sh`. Remove it with
`docker compose -f tests/e2e/docker-compose.yml down -v`. WordPress' own
review tool runs against the built zip:

```bash
cd tests/e2e
docker compose run --rm cli wp plugin install plugin-check --activate
docker compose run --rm cli wp plugin check /var/www/html/wp-content/plugins/kiscore/dist/kiscore
```

It reports one expected warning: `load_plugin_textdomain()` loads the bundled
German translations, which a plugin outside wordpress.org needs.

### Translations

Source strings are English. `languages/translate.py` holds the German texts
and writes `de_DE` (du) and `de_DE_formal` (Sie); it fails on a missing
translation or on wording that addresses the reader without both variants.

```bash
cd tests/e2e && docker compose run --rm cli wp i18n make-pot wp-content/plugins/kiscore wp-content/plugins/kiscore/languages/kiscore.pot --exclude=vendor,tests,dist && cd ../..
python3 languages/translate.py
for l in de_DE de_DE_formal; do msgfmt -o languages/kiscore-$l.mo languages/kiscore-$l.po; done
```

### Release

Bump the version in the plugin header, `KISCORE_VERSION` (both in
`kiscore.php`) and `Stable tag` in `readme.txt`; `composer build` refuses to
build when they differ. `Contributors:` in `readme.txt` names the
wordpress.org account `tpwd`, which submits the plugin to the directory.

The release source is the GitLab repository
[`tpwd/ki-score-wordpress-plugin`](https://gitlab.tpwd.de/tpwd/ki-score-wordpress-plugin).
After the checks above pass, commit the version and tag that commit as
`v<version>`. Build from that clean tagged checkout, publish `dist/kiscore.zip`
and its SHA-256 checksum as assets of the GitLab release. Fast-forward the
public GitHub repository to the same source, push the same tag, and publish
the identical ZIP and checksum there. Then copy that exact ZIP to KIscore's
`dashboard/public/downloads/kiscore-wordpress-<version>.zip`.
Record the release URL, source commit and checksum in KIscore's integration
documentation, and update `WORDPRESS_PLUGIN` there. Do not change plugin source
inside the KIscore repository or rebuild the ZIP there.

The GitLab repository is private. Public source and releases are available at
[`tpwd/ki-score-wordpress-plugin` on GitHub](https://github.com/tpwd/ki-score-wordpress-plugin).
KIscore also serves the same release ZIP directly. GitLab remains the source
for development and reviews; publish the tested release to both repositories
instead of maintaining separate versions.
