<?php

declare(strict_types=1);

namespace WpTexyConfig;

/**
 * Builds the public configuration array from whitelisted values only.
 *
 * Pure builder: WordPress and WP Texy! reads happen in Plugin, which
 * passes plain values in. Nothing outside the whitelist can leak,
 * because the output is assembled field by field.
 */
final class Config
{
    /**
     * @param array<string, mixed> $versions wordpress, php, wp_texy, wp_texyla, texy, api, profiles
     * @param array<string, mixed> $site theme, locale
     * @param array<string, mixed> $texyConfig result of wp_texy_config() for a guest
     * @return array<string, mixed>
     */
    public static function build(array $versions, array $site, array $texyConfig): array
    {
        $render = is_array($texyConfig['render_config'] ?? null) ? $texyConfig['render_config'] : [];

        return [
            'versions' => [
                'wordpress' => self::stringOrNull($versions['wordpress'] ?? null),
                'php' => self::stringOrNull($versions['php'] ?? null),
                'wp_texy' => self::stringOrNull($versions['wp_texy'] ?? null),
                'wp_texyla' => self::stringOrNull($versions['wp_texyla'] ?? null),
                'texy' => self::stringOrNull($versions['texy'] ?? null),
                'api' => self::intOrNull($versions['api'] ?? null),
                'profiles' => self::intOrNull($versions['profiles'] ?? $texyConfig['policy_version'] ?? null),
            ],
            'site' => [
                'theme' => self::stringOrNull($site['theme'] ?? null),
                'locale' => self::stringOrNull($site['locale'] ?? null),
            ],
            'settings' => [
                'post_types' => self::stringList($texyConfig['post_types'] ?? null),
                'comments' => ($texyConfig['comments'] ?? false) === true,
                'terms' => ($texyConfig['terms'] ?? false) === true,
                'heading_top' => self::intOrNull($render['heading_top'] ?? null),
                'typography' => ($render['typography'] ?? false) === true,
                'hyphenation' => ($render['hyphenation'] ?? false) === true,
                'excerpt_words' => self::intOrNull($texyConfig['excerpt_words'] ?? null),
                'guest_source_limit' => self::intOrNull($texyConfig['guest_source_limit'] ?? null),
            ],
            'guest_profile' => [
                'allowed_syntax' => self::enabledSyntax($texyConfig['allowed_syntax'] ?? null),
            ],
        ];
    }

    private static function stringOrNull(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    private static function intOrNull(mixed $value): ?int
    {
        return is_int($value) ? $value : null;
    }

    /**
     * @return list<string>
     */
    private static function stringList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $list = [];
        foreach ($value as $item) {
            if (is_string($item) && $item !== '') {
                $list[] = $item;
            }
        }

        return $list;
    }

    /**
     * WP Texy! reports syntax as a name => enabled map. Publish only
     * the enabled names, as a plain list.
     *
     * @return list<string>
     */
    private static function enabledSyntax(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $list = [];
        foreach ($value as $name => $enabled) {
            if (is_string($name) && $enabled === true) {
                $list[] = $name;
            } elseif (is_int($name) && is_string($enabled) && $enabled !== '') {
                $list[] = $enabled;
            }
        }

        return $list;
    }
}
