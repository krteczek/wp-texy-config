<?php

/**
 * Minimální náhrady WordPress API pro statickou analýzu.
 * Nejsou součástí produkčního balíčku a za běhu se nenačítají.
 */

class WP_Post
{
    public int $ID = 0;

    public int $post_author = 0;

    public string $post_type = 'post';

    public string $post_status = 'publish';
}

/**
 * @param callable $callback
 */
function add_action(string $hook_name, $callback, int $priority = 10, int $accepted_args = 1): void
{
}

/**
 * @param callable $callback
 */
function add_filter(string $hook_name, $callback, int $priority = 10, int $accepted_args = 1): void
{
}

function apply_filters(string $hook_name, mixed $value, mixed ...$args): mixed
{
    return $value;
}

function get_post(int $post_id): ?WP_Post
{
    return null;
}

function current_user_can(string $capability, mixed ...$args): bool
{
    return false;
}

function is_admin(): bool
{
    return false;
}

function get_current_user_id(): int
{
    return 0;
}

function wp_create_nonce(string $action): string
{
    return '';
}

function wp_verify_nonce(string $nonce, string $action): bool
{
    return false;
}

function admin_url(string $path = ''): string
{
    return $path;
}

function plugins_url(string $path = '', string $plugin = ''): string
{
    return $path;
}

function plugin_dir_path(string $file): string
{
    return dirname($file) . '/';
}

/**
 * @param list<string> $deps
 */
function wp_enqueue_script(
    string $handle,
    string $src,
    array $deps = [],
    string|false|null $version = false,
    bool $in_footer = false,
): void {
}

function get_user_locale(): string
{
    return 'cs_CZ';
}

function esc_html__(string $text, string $domain = 'default'): string
{
    return $text;
}

function esc_html(string $text): string
{
    return $text;
}


function comments_open(WP_Post $post): bool
{
    return false;
}

function is_singular(): bool
{
    return false;
}

function is_user_logged_in(): bool
{
    return false;
}

function get_option(string $option, mixed $default = false): mixed
{
    return $default;
}

function get_transient(string $key): mixed
{
    return false;
}

function set_transient(string $key, mixed $value, int $expiration = 0): bool
{
    return true;
}

class WP_Error
{
    /** @param array<string, mixed> $data */
    public function __construct(string $code = '', string $message = '', array $data = [])
    {
    }
}

class WP_REST_Response
{
    public function __construct(mixed $data = null, int $status = 200)
    {
    }

    public function header(string $key, string $value): void
    {
    }
}

class WP_Theme
{
    public function get(string $header): string|false
    {
        return false;
    }
}

function add_shortcode(string $tag, callable $callback): void
{
}

/** @param array<string, mixed> $args */
function register_setting(string $group, string $option, array $args = []): void
{
}

function add_options_page(string $pageTitle, string $menuTitle, string $capability, string $slug, callable $callback): void
{
}

function __(string $text, string $domain = 'default'): string
{
    return $text;
}

function esc_attr(string $text): string
{
    return $text;
}

function esc_url(string $url): string
{
    return $url;
}

function checked(bool $checked): void
{
}

function settings_fields(string $group): void
{
}

function submit_button(): void
{
}

function rest_url(string $path = ''): string
{
    return $path;
}

/** @param array<string, mixed> $args */
function register_rest_route(string $namespace, string $route, array $args): void
{
}

function get_bloginfo(string $show = ''): string
{
    return '';
}

function get_locale(): string
{
    return 'en_US';
}

function wp_get_theme(): WP_Theme
{
    return new WP_Theme();
}

function delete_option(string $option): bool
{
    return true;
}
