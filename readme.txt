=== Brandify Lite ===
Contributors: webpressagency
Tags: admin, white-label, branding, dark-mode, customization
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.0.0-alpha.11
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

White-label the WordPress admin for agencies: logos, colors, dark mode, login styling, and menu visibility.

== Description ==

Brandify Lite is the WordPress.org-facing build of Brandify. It focuses on safe, review-friendly admin customization.

* White labeling (logos, colors, footer, hide WordPress branding)
* Dark mode (admin bar toggle, per-user)
* Login customizer (visual only — no custom login slug)
* Basic menu editor (hide, reorder, rename)

Elementor dashboard widgets, custom login URLs, and advanced security tools ship in **Brandify Pro** (not in this plugin).

== External services ==

When Google Fonts integration is enabled in a future release, the site administrator may request font CSS from fonts.googleapis.com and fonts.gstatic.com. If a Google Fonts API key is saved, the plugin may call the Google Web Fonts API to refresh the font list.

* Data sent: administrator-configured API key; no end-user PII by default
* Terms: https://developers.google.com/fonts/terms
* Privacy: https://policies.google.com/privacy

== Changelog ==

= 2.0.0-alpha.11 =
* Dark mode: Elementor Overview widget (Agent Readiness card and chrome).

= 2.0.0-alpha.10 =
* Dark mode: Dashboard Activity widget (published post stripes, comment cards).

= 2.0.0-alpha.9 =
* Dark mode: Elementor conversion banner (`.e-conversion-banner__paper`).

= 2.0.0-alpha.8 =
* Dark mode: WordPress welcome panel column strip and Elementor dashboard promos (.e-notice).

= 2.0.0-alpha.7 =
* Central Settings API registry; Tools screen (export/import JSON, reset all).
* Menu editor module now offers shared bundle sanitizer for import and options.php.

= 2.0.0-alpha.6 =
* Menu editor (reorder, rename, hide, icons, roles).

= 2.0.0-alpha.5 =
* Login customizer (visual styling for wp-login.php).

= 2.0.0-alpha.4 =
* White labeling module (primary color, admin bar logo, footer, font stacks, optional Google Fonts).

= 2.0.0-alpha.2 =
* Dark mode module ported from Brandify v1 (admin bar toggle, schedule, per-user meta).

= 2.0.0-alpha.1 =
* Fresh wp.org scaffold. v1 port map in docs/V1-PORT-MAP.md.