<?php
/**
 * Plugin Name:       WP Texy Config
 * Description:       Publishes the WP Texy! configuration as JSON and a shortcode, only when the site owner enables it.
 * Version:           0.1.0
 * Requires at least: 7.0
 * Requires PHP:      8.4
 * Requires Plugins:  wp-texy
 * Author:            Petr Vaněk
 * License:           GPL-2.0-or-later
 * Text Domain:       wp-texy-config
 * Domain Path:       /languages
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

define('WP_TEXY_CONFIG_VERSION', '0.1.0');

require_once __DIR__ . '/includes/Config.php';
require_once __DIR__ . '/includes/Plugin.php';

add_action('plugins_loaded', static function (): void {
    WpTexyConfig\Plugin::boot();
});
