<?php

declare(strict_types=1);

namespace GildedRose;

final readonly class BackstagePassHandler extends AbstractItemHandler
{
    public function handles(Item $item): bool
    {
        return $item->name === 'Backstage passes to a TAFKAL80ETC concert';
    }

    public function updateQuality(Item $item): void
    {
        $item->sellIn--;

        if ($this->isExpired($item)) {
            $item->quality = QualityBounds::Min->value;
            return;
        }

        $increase = match (true) {
            $item->sellIn < 5 => 3,
            $item->sellIn < 10 => 2,
            default => 1,
        };

        $this->increaseQuality($item, $increase);
    }
}
