<?php

declare(strict_types=1);

namespace GildedRose;

abstract readonly class AbstractItemHandler implements ItemHandler
{
    protected function decreaseQuality(Item $item, int $amount = 1): void
    {
        $item->quality = max(QualityBounds::Min->value, $item->quality - $amount);
    }

    protected function increaseQuality(Item $item, int $amount = 1): void
    {
        $item->quality = min(QualityBounds::Max->value, $item->quality + $amount);
    }

    protected function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
