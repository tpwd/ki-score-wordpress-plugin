=== KIscore ===
Contributors: tpwd
Tags: ai, crawler, chatgpt, analytics, geo
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Track AI crawlers and visits from AI assistants in KIscore. Runs on your WordPress server without adding scripts or cookies.

== Description ==

See which pages AI crawlers read and which AI assistants bring visitors to your website. Connect your KIscore account to WordPress and open Analytics in the KIscore dashboard.

* **AI crawlers** shows requests from GPTBot, ClaudeBot, PerplexityBot and other AI crawlers.
* **AI referrals** shows visits from services such as ChatGPT and Perplexity. KIscore recognises these visits by the referrer or the utm_source parameter.

The plugin reports eligible page views from your server. KIscore discards unrelated traffic. On PHP-FPM and LiteSpeed, the plugin can deliver the page first and send the report afterwards. On other hosts, it sends the report without waiting for an API response.

== Installation ==

1. In KIscore, select your project and open [Settings → Traffic tracking](https://toolkit.kiscore.ai/dashboard/integration). Choose WordPress and download `kiscore.zip`.
2. In WordPress, open Plugins → Add Plugin → Upload Plugin. Upload the ZIP, install it and activate KIscore.
3. Copy the connection key from KIscore. Paste it under Settings → KIscore in WordPress and save.
4. Click "Check connection". This checks the key without sending visitor data or counting a visit.

= Can I keep the connection key outside the database? =

Set `KISCORE_CONNECTION_KEY` as a private environment variable or define it in `wp-config.php`. Replace the example value with the complete key.

`define( 'KISCORE_CONNECTION_KEY', 'your-site-id.your-tracking-secret' );`

Older installations can keep using `KISCORE_SITE_ID` and `KISCORE_TRACKING_SECRET`.

== Frequently Asked Questions ==

= How can I verify that visits are recorded? =

On a test site, append `?utm_source=chatgpt.com&utm_campaign=kiscore-integration-test` to a page URL and open it in a browser. If the URL already contains a question mark, start with `&`.

This counts as a real ChatGPT visit under [Analytics → AI referrals](https://toolkit.kiscore.ai/dashboard/ai-referrals). Each visitor counts once per day and source. Crawler requests appear under [Analytics → AI crawlers](https://toolkit.kiscore.ai/dashboard/crawlers).

= What does the last delivery status mean? =

It shows the most recently saved result of an automatic report. A successful request can be an ordinary page view that adds no entry to Analytics. On hosts that send without waiting for the API, the status may be unavailable or out of date. Click "Check connection" to check the saved key.

= What if my site runs behind a proxy or CDN? =

If WordPress sees the proxy IP for everyone, different visitors can count as one. The plugin reads `CF-Connecting-IP` automatically. Behind Cloudflare, ensure that visitors cannot reach the origin directly.

For other proxies, name a header that your proxy overwrites with one visitor IP on every request. For example, add `define( 'KISCORE_CLIENT_IP_HEADER', 'X-Real-IP' );` to `wp-config.php` if the proxy sets that header. The plugin rejects lists of addresses.

= Does it work with page caching? =

Only for requests that reach WordPress. A page cache delivers a stored page before plugins load, so this plugin cannot report it. Without changes, KIscore would only see the one request per cache period that refills the cache. Emptying the cache does not help, the next request stores the page again.

Exclude the requests KIscore needs from the cache instead. Everyone else keeps getting cached pages. The AI crawlers to exclude are: `GPTBot`, `OAI-SearchBot`, `ChatGPT-User`, `ClaudeBot`, `Claude-User`, `Claude-SearchBot`, `PerplexityBot`, `Perplexity-User`, `meta-externalagent`, `Meta-ExternalFetcher`, `MistralAI-User`, `DuckAssistBot`, `Amazonbot`, `CCBot`, `Bytespider`. Search engine crawlers such as Googlebot can stay cached.

* LiteSpeed Cache: under Cache → Excludes, add the crawlers to "Do Not Cache User Agents" and `utm_source` to "Do Not Cache Query Strings". Do not add `utm_source` to "Drop Query String".
* WP Rocket: under Advanced Rules, add the crawlers to "Never Cache User Agent(s)". WP Rocket ignores `utm_source` and serves the cached page; only its helper plugin "WP Rocket | Ignore Query Strings" removes `utm_source` from that list (do not add it to "Cache Query String(s)").
* WP Super Cache: under Settings → WP Super Cache → Advanced, add the crawlers to "Rejected User Agents" and a line `utm_source=` to "Rejected URL Strings". Leave "Tracking parameters" disabled.

Then empty the cache once, so pages stored before the change are no longer served.

To check the result, open `/?utm_source=test` twice in a private window. If the second view does not come from the cache (with WP Super Cache, the comment "Cached page generated by WP-Super-Cache" at the end of the page source is missing), the request reaches WordPress.

Visits referred by an AI assistant without `utm_source`, recognised only by their referrer, still receive cached pages and are not reported. A CDN that caches HTML needs the same exclusions in its own settings.

= Which requests are reported? =

Frontend GET requests for HTML pages. Not reported: the admin area, REST API, AJAX, cron, feeds, robots.txt, previews, redirects, browser prefetches and requests without a valid visitor IP.

== External services ==

This plugin sends data to the KIscore tracking API at `https://api.kiscore.ai/track/<site-id>`, operated by KIscore (https://kiscore.ai). It is needed to show AI crawler visits and AI referrals in your KIscore account.

For each eligible page view, the plugin sends the path with its `utm_*` parameters, the visitor's user agent, the referrer and the visitor IP, together with the site ID and tracking secret from your connection key. KIscore counts human visitors using a daily hash and does not store their IP addresses. Crawler records include the IP. Nothing is sent before you enter a connection key.

The "Check connection" button sends one request without visitor data.

The transfer applies to all eligible page views because KIscore classifies the requests on its servers. Describe this transfer in your privacy policy.

The service is provided under the KIscore [terms of service](https://kiscore.ai/terms) and [privacy policy](https://kiscore.ai/privacy).

== Changelog ==

= 1.1.5 =
* Follow the new setup steps to save your connection key and check the connection from WordPress.
* See the latest delivery status separately from the connection check, with clearer guidance in English and German.

= 1.1.4 =
* Name the author of the plugin apart from the plugin's own page, as the plugin directory requires; no change to the plugin itself.

= 1.1.3 =
* Name the wordpress.org contributor; no change to the plugin itself.

= 1.1.2 =
* Store the connection key on the first save of a fresh install; it used to need a second save.
* Link the KIscore terms and privacy policy and name the data transfer for the site's privacy policy.

= 1.1.1 =
* Send page views without waiting for the API response on Apache/mod_php.
* Keep confirmed delivery status separate from background delivery without a response.

= 1.1.0 =
* One connection key from the KIscore dashboard replaces the separate site ID and tracking secret. Existing settings keep working.
* Behind Cloudflare the visitor IP is read from CF-Connecting-IP without configuration. Other proxy headers are set with KISCORE_CLIENT_IP_HEADER in wp-config.php; the settings field is gone, and a header saved there in 1.0 no longer applies.

= 1.0.1 =
* The connection check accepts KIscore's answer instead of reporting HTTP 201 as an error.
* The visitor IP header may also be entered as HTTP_X_REAL_IP, and a header that version 1.0.0 saved without underscores (HTTPXREALIP) is recognised again.
* An empty constant in wp-config.php no longer hides an environment variable of the same name.
* An empty constant in wp-config.php no longer locks the settings field.
* Deleting the plugin removes its settings on every site of a multisite network.
* The FAQ explains how to exclude AI crawlers and AI referrals from LiteSpeed Cache, WP Rocket and WP Super Cache.

= 1.0.0 =
* First release.
