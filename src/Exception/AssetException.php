<?php

declare(strict_types=1);

namespace iXludaTech\Asset\Exception;

class AssetException extends \RuntimeException
{
    public static function fileNotFound(string $path): self
    {
        return new self(sprintf('Asset file "%s" not found.', $path));
    }

    public static function invalidManifest(string $path, string $reason = ''): self
    {
        return new self(sprintf('Invalid manifest file "%s": %s', $path, $reason));
    }

    public static function unsupportedHashAlgorithm(string $algorithm): self
    {
        return new self(sprintf('Hash algorithm "%s" is not supported on this system.', $algorithm));
    }
}
