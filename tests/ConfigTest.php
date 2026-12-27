<?php

declare(strict_types=1);

namespace WpTexyConfig\Tests;

use PHPUnit\Framework\TestCase;
use WpTexyConfig\Config;

final class ConfigTest extends TestCase
{
    public function testBuildsWhitelistedConfig(): void
    {
        $config = Config::build(
            [
                'wordpress' => '7.2',
                'php' => '8.5.0',
                'wp_texy' => '0.2.0',
                'wp_texyla' => '0.1.0',
                'texy' => '4.0.1',
                'api' => 1,
                'secret_path' => '/var/www/secret',
            ],
            ['theme' => 'Twenty Twenty-Five', 'locale' => 'cs_CZ', 'admin_email' => 'a@b.cz'],
            [
                'policy_version' => 5,
                'post_types' => ['post', 'page'],
                'comments' => true,
                'terms' => true,
                'render_config' => ['heading_top' => 2, 'typography' => true, 'hyphenation' => true],
                'excerpt_words' => 55,
                'guest_source_limit' => 16384,
                'allowed_syntax' => ['phrase/strong' => true, 'block/code' => true, 'image' => false],
            ],
        );

        self::assertSame('0.2.0', $config['versions']['wp_texy']);
        self::assertSame(5, $config['versions']['profiles']);
        self::assertSame(['post', 'page'], $config['settings']['post_types']);
        self::assertTrue($config['settings']['comments']);
        self::assertSame(2, $config['settings']['heading_top']);
        self::assertSame(['phrase/strong', 'block/code'], $config['guest_profile']['allowed_syntax']);
        self::assertArrayNotHasKey('secret_path', $config['versions']);
        self::assertArrayNotHasKey('admin_email', $config['site']);
    }

    public function testMissingValuesBecomeNullAndFalse(): void
    {
        $config = Config::build([], [], []);

        self::assertNull($config['versions']['wordpress']);
        self::assertNull($config['settings']['heading_top']);
        self::assertFalse($config['settings']['comments']);
        self::assertSame([], $config['settings']['post_types']);
        self::assertSame([], $config['guest_profile']['allowed_syntax']);
    }

    public function testNonStringListItemsAreDropped(): void
    {
        $config = Config::build([], [], ['post_types' => ['post', 42, '', null]]);

        self::assertSame(['post'], $config['settings']['post_types']);
    }
}
