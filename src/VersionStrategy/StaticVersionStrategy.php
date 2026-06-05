<?php

declare(strict_types=1);

namespace iXludaTech\Asset\VersionStrategy;

use iXludaTech\Asset\Asset;
use iXludaTech\Asset\AssetStrategyContract;
use Symfony\Component\Asset\VersionStrategy\StaticVersionStrategy as SymfonyStaticStrategy;

class StaticVersionStrategy extends Asset implements AssetStrategyContract
{
    public function __construct(string $version, string $format = null)
    {
        parent::__construct(new SymfonyStaticStrategy($version, $format));
    }

    public function url(string $path): string
    {
        return $this->package->getUrl($path);
    }

    public function getVersion(string $path): string
    {
        return $this->package->getVersion($path);
    }
}
