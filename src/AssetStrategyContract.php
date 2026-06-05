<?php

declare(strict_types=1);

namespace iXludaTech\Asset;

interface AssetStrategyContract
{
    public function url(string $path): string;

    public function getVersion(string $path): string;
}
