<?php

declare(strict_types=1);

namespace GildedRose;

final readonly class AgedBrieHandler extends AbstractItemHandler
{
    public function handles(Item $item): bool
    {
        return $item->name === 'Aged Brie';
    }

    public function updateQuality(Item $item): void
    {
        $item->sellIn--;
        $increase = $this->isExpired($item) ? 2 : 1;
        $this->increaseQuality($item, $increase);
    }
}
