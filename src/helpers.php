<?php

declare(strict_types=1);

use iXludaTech\Asset\AssetStrategyContract;
use iXludaTech\Asset\Exception\AssetException;
use iXludaTech\Asset\VersionStrategy\FileHashVersionStrategy;
use iXludaTech\Asset\VersionStrategy\FileMtimeVersionStrategy;
use iXludaTech\Asset\VersionStrategy\ManifestVersionStrategy;
use iXludaTech\Asset\VersionStrategy\StaticVersionStrategy;

if (!function_exists('asset')) {
    function asset(
        string $path,
        ?string $query = null,
        string $strategy = 'hash',
        ?string $publicDir = null,
    ): string {
        $versionStrategy = resolve_version_strategy($strategy, $query, $publicDir);

        return $versionStrategy->url($path);
    }
}

if (!function_exists('resolve_version_strategy')) {
    function resolve_version_strategy(
        string $strategy = 'hash',
        ?string $query = null,
        ?string $publicDir = null,
    ): AssetStrategyContract {
        return match ($strategy) {
            'mtime', 'filemtime' => new FileMtimeVersionStrategy($publicDir),
            'static' => new StaticVersionStrategy(md5('random'), $query ?? '%s?%s'),
            'hash', 'md5', 'sha1', 'sha256' => new FileHashVersionStrategy($strategy, $publicDir),
            'manifest' => throw new AssetException('Manifest path is required for "manifest" strategy. Use asset_manifest() instead.'),
            default => throw new AssetException(sprintf('Unknown version strategy "%s".', $strategy)),
        };
    }
}

if (!function_exists('asset_manifest')) {
    function asset_manifest(string $path, string $manifestPath): string
    {
        $strategy = new ManifestVersionStrategy($manifestPath);

        return $strategy->url($path);
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path, ?string $baseUrl = null): string
    {
        $path = ltrim($path, '/');

        return $baseUrl ? rtrim($baseUrl, '/') . '/' . $path : '/' . $path;
    }
}
