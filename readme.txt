=== Font & Icon Loader ===
Contributors: carlosmr96
Donate link: https://www.paypal.me/carlosmr96/5
Tags: fonts, icons, typography
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.0.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Load a local font or Google Fonts and a pinned Font Awesome Free release.

== Description ==

Settings > Fonts and icons. Choose a family, weights and optional local WOFF2 URL (one static weight or a variable font). Apply to body or load only. Local files must be hosted on the home domain and properly licensed.

== External services ==

External requests are opt-in. Google Fonts requests fonts.googleapis.com and fonts.gstatic.com (https://policies.google.com/privacy and https://policies.google.com/terms). Font Awesome Free versions 5.15.4, 6.5.2 and 6.7.2 are served locally. Each assets directory includes the upstream license. Source: https://github.com/FortAwesome/Font-Awesome (matching version tags). CSS adjusted to use WOFF2 only. Visitors send their IP and browser metadata to enabled providers. Review consent and existing theme assets first.

== Installation ==

1. Upload the individual ZIP under Plugins > Add New on a staging site.
2. Activate the plugin. See Description for usage.

== Frequently Asked Questions ==

= What happens when I deactivate the plugin? =

Your content and settings are retained. Remove any shortcodes from published pages before deactivation.

= Can I use this on a multisite network? =

This version is intended for individual sites. Network-wide activation is not supported.

== Changelog ==

= 1.0.1 =
* Use native translation discovery on WordPress 6.8 and later.
* Show a one-time notice only after a confirmed settings save.

= 1.0.0 =
* First release. Includes English and Spanish interface strings.
