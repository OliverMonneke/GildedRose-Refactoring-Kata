<?php

declare(strict_types=1);

namespace GildedRose;

final readonly class ConjuredItemHandler extends AbstractItemHandler
{
    public function handles(Item $item): bool
    {
        return str_starts_with($item->name, 'Conjured');
    }

    public function updateQuality(Item $item): void
    {
        $item->sellIn--;
        $degradation = $this->isExpired($item) ? 4 : 2;
        $this->decreaseQuality($item, $degradation);
    }
}
