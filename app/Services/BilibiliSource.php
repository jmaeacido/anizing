<?php

namespace App\Services;

class BilibiliSource
{
    /**
     * @return array{type: 'bvid'|'episode', id: string}|null
     */
    public function parse(string $source): ?array
    {
        $source = trim($source);

        if (preg_match('/^BV[0-9A-Za-z]{10}$/', $source) === 1) {
            return ['type' => 'bvid', 'id' => $source];
        }

        if (preg_match('/^(?:ep)?([1-9][0-9]*)$/i', $source, $matches) === 1) {
            return ['type' => 'episode', 'id' => $matches[1]];
        }

        $parts = parse_url($source);

        if (! is_array($parts)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');

        if (! in_array($host, ['bilibili.com', 'www.bilibili.com', 'm.bilibili.com', 'player.bilibili.com'], true)) {
            return null;
        }

        parse_str($parts['query'] ?? '', $query);

        if (isset($query['bvid']) && is_string($query['bvid']) && preg_match('/^BV[0-9A-Za-z]{10}$/', $query['bvid']) === 1) {
            return ['type' => 'bvid', 'id' => $query['bvid']];
        }

        if (isset($query['episodeId']) && preg_match('/^[1-9][0-9]*$/', (string) $query['episodeId']) === 1) {
            return ['type' => 'episode', 'id' => (string) $query['episodeId']];
        }

        $path = $parts['path'] ?? '';

        if (preg_match('~/video/(BV[0-9A-Za-z]{10})(?:/|$)~', $path, $matches) === 1) {
            return ['type' => 'bvid', 'id' => $matches[1]];
        }

        if (preg_match('~/bangumi/play/ep([1-9][0-9]*)(?:/|$)~', $path, $matches) === 1) {
            return ['type' => 'episode', 'id' => $matches[1]];
        }

        return null;
    }

    /**
     * @param  array{type: 'bvid'|'episode', id: string}  $source
     */
    public function storageKey(array $source): string
    {
        return $source['type'].':'.$source['id'];
    }

    public function embedUrl(string $storageKey): ?string
    {
        [$type, $id] = array_pad(explode(':', $storageKey, 2), 2, null);

        if ($type === 'bvid' && is_string($id) && preg_match('/^BV[0-9A-Za-z]{10}$/', $id) === 1) {
            $parameter = ['bvid' => $id];
        } elseif ($type === 'episode' && is_string($id) && preg_match('/^[1-9][0-9]*$/', $id) === 1) {
            $parameter = ['episodeId' => $id];
        } else {
            return null;
        }

        return 'https://player.bilibili.com/player.html?'.http_build_query([
            ...$parameter,
            'poster' => 1,
            'autoplay' => 0,
            'danmaku' => 0,
        ]);
    }
}
