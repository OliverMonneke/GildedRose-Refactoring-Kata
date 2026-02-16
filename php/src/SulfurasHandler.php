<?php

declare(strict_types=1);

namespace GildedRose;

final readonly class SulfurasHandler extends AbstractItemHandler
{
    public function handles(Item $item): bool
    {
        return $item->name === 'Sulfuras, Hand of Ragnaros';
    }

    public function updateQuality(Item $item): void
    {
        // Legendary item: neither sellIn nor quality ever change
    }
}
