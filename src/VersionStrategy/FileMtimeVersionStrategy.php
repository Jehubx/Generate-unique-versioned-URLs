<?php

declare(strict_types=1);

namespace iXludaTech\Asset\VersionStrategy;

use iXludaTech\Asset\AssetStrategyContract;
use Symfony\Component\Asset\Exception\LogicException;
use Symfony\Component\Asset\VersionStrategy\VersionStrategyInterface;

class FileMtimeVersionStrategy implements VersionStrategyInterface, AssetStrategyContract
{
    private ?string $publicDir;

    public function __construct(?string $publicDir = null)
    {
        $this->publicDir = $publicDir;
    }

    public function getVersion(string $path): string
    {
        $absolutePath = $this->resolveAbsolutePath($path);

        if (!file_exists($absolutePath)) {
            throw new LogicException(sprintf('File "%s" does not exist.', $absolutePath));
        }

        return (string) filemtime($absolutePath);
    }

    public function applyVersion(string $path): string
    {
        $version = $this->getVersion($path);

        if ('' === $version) {
            return $path;
        }

        $versionized = sprintf('%s?%s', ltrim($path, '/'), $version);

        return $path[0] === '/' ? '/' . $versionized : $versionized;
    }

    public function url(string $path): string
    {
        return $this->applyVersion($path);
    }

    private function resolveAbsolutePath(string $path): string
    {
        $basePath = $this->publicDir ? rtrim($this->publicDir, DIRECTORY_SEPARATOR) : getcwd();
        $relativePath = ltrim($path, '/\\');
        $resolved = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

        return realpath($resolved) ?: $resolved;
    }
}
