<?php

declare(strict_types=1);

namespace WpTexyConfig;

/**
 * Publishes the WP Texy! configuration, but only when the site owner
 * consciously enables it. Read-only: a JSON route and a shortcode,
 * both fed from the same whitelisted array.
 */
final class Plugin
{
    public const OPTION = 'wp_texy_config_public';

    public static function boot(): void
    {
        add_action('admin_init', [self::class, 'registerSettings']);
        add_action('admin_menu', [self::class, 'registerSettingsPage']);
        add_action('rest_api_init', [self::class, 'registerRoute']);
        add_shortcode('wp_texy_config', [self::class, 'renderShortcode']);
    }

    public static function isPublic(): bool
    {
        return get_option(self::OPTION, false) === true
            || get_option(self::OPTION, false) === '1';
    }

    public static function registerSettings(): void
    {
        register_setting('wp_texy_config', self::OPTION, [
            'type' => 'boolean',
            'default' => false,
            'sanitize_callback' => static fn (mixed $value): bool => $value === true || $value === '1' || $value === 1,
        ]);
    }

    public static function registerSettingsPage(): void
    {
        add_options_page(
            __('WP Texy Config', 'wp-texy-config'),
            __('WP Texy Config', 'wp-texy-config'),
            'manage_options',
            'wp-texy-config',
            [self::class, 'renderSettingsPage'],
        );
    }

    public static function renderSettingsPage(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $public = self::isPublic();
        $jsonUrl = rest_url('wp-texy-config/v1/config');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('WP Texy Config', 'wp-texy-config'); ?></h1>
            <p><?php echo esc_html__('Publishes the WP Texy! configuration of this site as JSON and through the [wp_texy_config] shortcode. Nothing is published until you enable it here.', 'wp-texy-config'); ?></p>
            <form method="post" action="options.php">
                <?php settings_fields('wp_texy_config'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php echo esc_html__('Publish configuration', 'wp-texy-config'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr(self::OPTION); ?>" value="1" <?php checked($public); ?>>
                                <?php echo esc_html__('Make the configuration publicly readable', 'wp-texy-config'); ?>
                            </label>
                            <p class="description">
                                <?php echo esc_html__('Versions, theme, locale, WP Texy! settings and the guest profile syntax list. No paths, keys or operational data.', 'wp-texy-config'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
            <?php if ($public) : ?>
                <p>
                    <?php echo esc_html__('JSON:', 'wp-texy-config'); ?>
                    <a href="<?php echo esc_url($jsonUrl); ?>"><?php echo esc_html($jsonUrl); ?></a>
                </p>
            <?php endif; ?>
        </div>
        <?php
    }

    public static function registerRoute(): void
    {
        register_rest_route('wp-texy-config/v1', '/config', [
            'methods' => 'GET',
            'callback' => [self::class, 'restConfig'],
            'permission_callback' => '__return_true',
        ]);
    }

    public static function restConfig(): \WP_REST_Response|\WP_Error
    {
        $config = self::publicConfig();
        if ($config === null) {
            // Disabled or WP Texy! unavailable: the route behaves as if
            // it did not exist, so nothing about the site is revealed.
            return new \WP_Error(
                'rest_no_route',
                __('No route was found matching the URL and request method.', 'wp-texy-config'),
                ['status' => 404],
            );
        }

        $response = new \WP_REST_Response($config, 200);
        $response->header('Cache-Control', 'no-store');

        return $response;
    }

    public static function renderShortcode(): string
    {
        $config = self::publicConfig();
        if ($config === null) {
            return '';
        }

        $rows = [];
        foreach (self::flatten($config) as $label => $value) {
            $rows[] = '<tr><th scope="row">' . esc_html($label) . '</th><td>'
                . esc_html($value) . '</td></tr>';
        }

        return '<table class="wp-texy-config"><tbody>' . implode('', $rows) . '</tbody></table>';
    }

    /**
     * @return array<string, mixed>|null null when publishing is off or
     *                                    WP Texy! is not available
     */
    private static function publicConfig(): ?array
    {
        if (!self::isPublic() || !function_exists('wp_texy_config')) {
            return null;
        }

        $theme = wp_get_theme();

        return Config::build(
            [
                'wordpress' => get_bloginfo('version'),
                'php' => PHP_VERSION,
                'wp_texy' => defined('WP_TEXY_VERSION') ? (string) constant('WP_TEXY_VERSION') : null,
                'wp_texyla' => defined('WP_TEXYLA_VERSION') ? (string) constant('WP_TEXYLA_VERSION') : null,
                'texy' => class_exists('Texy\\Texy') ? \Texy\Texy::VERSION : null,
                'api' => defined('WP_TEXY_API_VERSION') ? (int) constant('WP_TEXY_API_VERSION') : null,
                'profiles' => null,
            ],
            [
                'theme' => is_string($theme->get('Name')) && $theme->get('Name') !== '' ? $theme->get('Name') : null,
                'locale' => get_locale(),
            ],
            // Guest context: author 0, so the published syntax list is
            // exactly what a visitor in comments may use.
            wp_texy_config(['author_id' => 0]),
        );
    }

    /**
     * @param array<string, mixed> $config
     * @return array<string, string>
     */
    private static function flatten(array $config): array
    {
        $labels = [
            'versions.wordpress' => __('WordPress', 'wp-texy-config'),
            'versions.php' => __('PHP', 'wp-texy-config'),
            'versions.wp_texy' => __('WP Texy!', 'wp-texy-config'),
            'versions.wp_texyla' => __('WP Texyla', 'wp-texy-config'),
            'versions.texy' => __('Texy', 'wp-texy-config'),
            'versions.api' => __('WP Texy! API', 'wp-texy-config'),
            'versions.profiles' => __('Profiles version', 'wp-texy-config'),
            'site.theme' => __('Theme', 'wp-texy-config'),
            'site.locale' => __('Locale', 'wp-texy-config'),
            'settings.post_types' => __('Post types', 'wp-texy-config'),
            'settings.comments' => __('Texy comments', 'wp-texy-config'),
            'settings.terms' => __('Texy term descriptions', 'wp-texy-config'),
            'settings.heading_top' => __('Top heading level', 'wp-texy-config'),
            'settings.typography' => __('Typography', 'wp-texy-config'),
            'settings.hyphenation' => __('Hyphenation', 'wp-texy-config'),
            'settings.excerpt_words' => __('Excerpt words', 'wp-texy-config'),
            'settings.guest_source_limit' => __('Guest source limit (bytes)', 'wp-texy-config'),
            'guest_profile.allowed_syntax' => __('Guest profile syntax', 'wp-texy-config'),
        ];

        $flat = [];
        foreach ($config as $section => $values) {
            if (!is_array($values)) {
                continue;
            }
            foreach ($values as $key => $value) {
                $path = $section . '.' . $key;
                $flat[$labels[$path] ?? $path] = self::displayValue($value);
            }
        }

        return $flat;
    }

    private static function displayValue(mixed $value): string
    {
        if ($value === null) {
            return '—';
        }
        if (is_bool($value)) {
            return $value
                ? __('yes', 'wp-texy-config')
                : __('no', 'wp-texy-config');
        }
        if (is_array($value)) {
            return implode(', ', array_map(static fn (mixed $item): string => (string) $item, $value));
        }

        return (string) $value;
    }
}
