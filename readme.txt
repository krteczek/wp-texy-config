=== WP Texy Config ===
Contributors: krteczek
Tags: texy, configuration, json, rest-api
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 8.4
Requires Plugins: wp-texy
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Publishes the WP Texy! configuration as JSON and a shortcode, only when the site owner enables it.

== Description ==

WP Texy Config reads the configuration of the WP Texy! plugin through its
public API and publishes it in two places fed from the same whitelisted
array:

* JSON at `GET /wp-json/wp-texy-config/v1/config`
* a `[wp_texy_config]` shortcode rendering the same values as a table

Nothing is published until the site owner consciously enables it in
Settings → WP Texy Config. While disabled, the JSON route answers 404
and the shortcode renders nothing.

Published values: WordPress, PHP, WP Texy!, WP Texyla and Texy versions,
API and profile versions, theme, locale, WP Texy! settings (post types,
comments, term descriptions, top heading level, typography, hyphenation,
excerpt words, guest source limit) and the guest profile syntax list.
No server paths, keys or operational data.

The plugin is read-only. It does not change any setting and does not
render Texy content.

== Installation ==

Requirements: WordPress 7.x (minimum 7.0), PHP 8.4 or newer and the
WP Texy! plugin active.

1. Upload the plugin ZIP through Plugins → Add New → Upload Plugin.
2. Activate WP Texy Config.
3. Enable publishing in Settings → WP Texy Config.

== Changelog ==

= 0.1.0 =
* First release: opt-in JSON route and shortcode publishing the
  whitelisted WP Texy! configuration.
