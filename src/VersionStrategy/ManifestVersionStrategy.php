<?php

declare(strict_types=1);

namespace iXludaTech\Asset\VersionStrategy;

use iXludaTech\Asset\AssetStrategyContract;
use Symfony\Component\Asset\Exception\AssetNotFoundException;
use Symfony\Component\Asset\Exception\LogicException;
use Symfony\Component\Asset\VersionStrategy\VersionStrategyInterface;

class ManifestVersionStrategy implements VersionStrategyInterface, AssetStrategyContract
{
    private array $manifest = [];
    private string $manifestPath;

    public function __construct(string $manifestPath)
    {
        if (!file_exists($manifestPath)) {
            throw new LogicException(sprintf('Manifest file "%s" does not exist.', $manifestPath));
        }

        $this->manifestPath = $manifestPath;
        $this->loadManifest();
    }

    public function getVersion(string $path): string
    {
        return $this->manifest[$path] ?? throw new AssetNotFoundException(
            sprintf('Asset "%s" not found in manifest "%s".', $path, $this->manifestPath)
        );
    }

    public function applyVersion(string $path): string
    {
        return $this->manifest[$path] ?? throw new AssetNotFoundException(
            sprintf('Asset "%s" not found in manifest "%s".', $path, $this->manifestPath)
        );
    }

    public function url(string $path): string
    {
        return $this->applyVersion($path);
    }

    private function loadManifest(): void
    {
        $content = file_get_contents($this->manifestPath);

        if (false === $content) {
            throw new LogicException(sprintf('Unable to read manifest file "%s".', $this->manifestPath));
        }

        $decoded = json_decode($content, true);

        if (JSON_ERROR_NONE !== json_last_error()) {
            throw new LogicException(sprintf(
                'Invalid JSON in manifest file "%s": %s.',
                $this->manifestPath,
                json_last_error_msg()
            ));
        }

        $this->manifest = $decoded;
    }

    public function reload(): void
    {
        $this->loadManifest();
    }
}
