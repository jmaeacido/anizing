<?php

namespace Tests\Unit;

use App\Services\BilibiliSource;
use PHPUnit\Framework\TestCase;

class BilibiliSourceTest extends TestCase
{
    public function test_it_parses_supported_bilibili_sources(): void
    {
        $service = new BilibiliSource;

        $this->assertSame(['type' => 'bvid', 'id' => 'BV1xx411c7mD'], $service->parse('https://www.bilibili.com/video/BV1xx411c7mD'));
        $this->assertSame(['type' => 'bvid', 'id' => 'BV1xx411c7mD'], $service->parse('BV1xx411c7mD'));
        $this->assertSame(['type' => 'episode', 'id' => '12345'], $service->parse('https://www.bilibili.com/bangumi/play/ep12345'));
        $this->assertSame(['type' => 'episode', 'id' => '12345'], $service->parse('https://player.bilibili.com/player.html?episodeId=12345'));
    }

    public function test_it_rejects_untrusted_or_malformed_sources(): void
    {
        $service = new BilibiliSource;

        $this->assertNull($service->parse('https://example.com/video/BV1xx411c7mD'));
        $this->assertNull($service->parse('javascript:alert(1)'));
        $this->assertNull($service->parse('not-a-video'));
        $this->assertNull($service->parse('http://['));
    }

    public function test_it_builds_only_valid_official_embed_urls(): void
    {
        $service = new BilibiliSource;

        $this->assertSame('https://player.bilibili.com/player.html?bvid=BV1xx411c7mD&poster=1&autoplay=0&danmaku=0', $service->embedUrl('bvid:BV1xx411c7mD'));
        $this->assertSame('https://player.bilibili.com/player.html?episodeId=12345&poster=1&autoplay=0&danmaku=0', $service->embedUrl('episode:12345'));
        $this->assertNull($service->embedUrl('url:https://example.com'));
    }
}
