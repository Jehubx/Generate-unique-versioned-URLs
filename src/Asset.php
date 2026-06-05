<?php

declare(strict_types=1);

namespace iXludaTech\Asset;

use Symfony\Component\Asset\Package;
use Symfony\Component\Asset\VersionStrategy\VersionStrategyInterface;

abstract class Asset
{
    protected Package $package;

    public function __construct(VersionStrategyInterface $strategy)
    {
        $this->package = static::createPackage($strategy);
    }

    public static function createPackage(VersionStrategyInterface $strategy): Package
    {
        return new Package($strategy);
    }
}
