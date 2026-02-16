<?php

declare(strict_types=1);

namespace GildedRose;

final readonly class NormalItemHandler extends AbstractItemHandler
{
    public function handles(Item $item): bool
    {
        return !$this->isSpecialItem($item);
    }

    public function updateQuality(Item $item): void
    {
        $item->sellIn--;
        $degradation = $this->isExpired($item) ? 2 : 1;
        $this->decreaseQuality($item, $degradation);
    }

    private function isSpecialItem(Item $item): bool
    {
        return $item->name === 'Aged Brie'
            || $item->name === 'Backstage passes to a TAFKAL80ETC concert'
            || $item->name === 'Sulfuras, Hand of Ragnaros'
            || str_starts_with($item->name, 'Conjured');
    }
}
