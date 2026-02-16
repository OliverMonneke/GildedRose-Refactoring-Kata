<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class GildedRoseTest extends TestCase
{
    // ── Normal Items ──────────────────────────────────────────────

    #[Test]
    public function normalItemDecreasesSellInByOne(): void
    {
        $items = [new Item('Elixir of the Mongoose', 10, 20)];
        $this->updateOnce($items);

        $this->assertSame(9, $items[0]->sellIn);
    }

    #[Test]
    public function normalItemDecreasesQualityByOne(): void
    {
        $items = [new Item('+5 Dexterity Vest', 10, 20)];
        $this->updateOnce($items);

        $this->assertSame(19, $items[0]->quality);
    }

    #[Test]
    public function normalItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $items = [new Item('+5 Dexterity Vest', 0, 10)];
        $this->updateOnce($items);

        $this->assertSame(8, $items[0]->quality);
    }

    #[Test]
    public function normalItemDegradesTwiceAsFastWellPastSellDate(): void
    {
        $items = [new Item('+5 Dexterity Vest', -5, 10)];
        $this->updateOnce($items);

        $this->assertSame(8, $items[0]->quality);
    }

    #[Test]
    public function normalItemQualityNeverNegative(): void
    {
        $items = [new Item('+5 Dexterity Vest', 5, 0)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function normalItemQualityNeverNegativeAfterSellDate(): void
    {
        $items = [new Item('+5 Dexterity Vest', -1, 1)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function normalItemQualityStaysAtZeroAfterSellDate(): void
    {
        $items = [new Item('+5 Dexterity Vest', -1, 0)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function normalItemNameDoesNotChange(): void
    {
        $items = [new Item('foo', 5, 5)];
        $this->updateOnce($items);

        $this->assertSame('foo', $items[0]->name);
    }

    // ── Aged Brie ─────────────────────────────────────────────────

    #[Test]
    public function agedBrieIncreasesQualityBeforeSellDate(): void
    {
        $items = [new Item('Aged Brie', 5, 10)];
        $this->updateOnce($items);

        $this->assertSame(11, $items[0]->quality);
    }

    #[Test]
    public function agedBrieIncreasesQualityTwiceAfterSellDate(): void
    {
        $items = [new Item('Aged Brie', 0, 10)];
        $this->updateOnce($items);

        $this->assertSame(12, $items[0]->quality);
    }

    #[Test]
    public function agedBrieQualityNeverExceeds50(): void
    {
        $items = [new Item('Aged Brie', 5, 50)];
        $this->updateOnce($items);

        $this->assertSame(50, $items[0]->quality);
    }

    #[Test]
    public function agedBrieQualityNeverExceeds50AfterSellDate(): void
    {
        $items = [new Item('Aged Brie', -1, 49)];
        $this->updateOnce($items);

        $this->assertSame(50, $items[0]->quality);
    }

    #[Test]
    public function agedBrieAt50StaysAt50AfterSellDate(): void
    {
        $items = [new Item('Aged Brie', -1, 50)];
        $this->updateOnce($items);

        $this->assertSame(50, $items[0]->quality);
    }

    #[Test]
    public function agedBrieDecreasesSellIn(): void
    {
        $items = [new Item('Aged Brie', 2, 0)];
        $this->updateOnce($items);

        $this->assertSame(1, $items[0]->sellIn);
    }

    // ── Sulfuras ──────────────────────────────────────────────────

    #[Test]
    public function sulfurasNeverChangesSellIn(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', 5, 80)];
        $this->updateOnce($items);

        $this->assertSame(5, $items[0]->sellIn);
    }

    #[Test]
    public function sulfurasNeverChangesQuality(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', 5, 80)];
        $this->updateOnce($items);

        $this->assertSame(80, $items[0]->quality);
    }

    #[Test]
    public function sulfurasWithNegativeSellIn(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', -1, 80)];
        $this->updateOnce($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(80, $items[0]->quality);
    }

    #[Test]
    public function sulfurasWithZeroSellIn(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', 0, 80)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->sellIn);
        $this->assertSame(80, $items[0]->quality);
    }

    // ── Backstage Passes ──────────────────────────────────────────

    #[Test]
    public function backstagePassIncreasesBy1WhenMoreThan10Days(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20)];
        $this->updateOnce($items);

        $this->assertSame(21, $items[0]->quality);
    }

    #[Test]
    public function backstagePassIncreasesBy1At11Days(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 11, 20)];
        $this->updateOnce($items);

        // sellIn becomes 10 → 10 is NOT < 10, so only +1 base
        $this->assertSame(21, $items[0]->quality);
    }

    #[Test]
    public function backstagePassIncreasesBy2At10Days(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20)];
        $this->updateOnce($items);

        $this->assertSame(22, $items[0]->quality);
    }

    #[Test]
    public function backstagePassIncreasesBy2At7Days(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 7, 20)];
        $this->updateOnce($items);

        $this->assertSame(22, $items[0]->quality);
    }

    #[Test]
    public function backstagePassIncreasesBy2At6Days(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 6, 20)];
        $this->updateOnce($items);

        // sellIn becomes 5 → 5 is NOT < 5, so +2
        $this->assertSame(22, $items[0]->quality);
    }

    #[Test]
    public function backstagePassIncreasesBy3At5Days(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20)];
        $this->updateOnce($items);

        $this->assertSame(23, $items[0]->quality);
    }

    #[Test]
    public function backstagePassIncreasesBy3At1Day(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 1, 20)];
        $this->updateOnce($items);

        $this->assertSame(23, $items[0]->quality);
    }

    #[Test]
    public function backstagePassDropsToZeroAfterConcert(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function backstagePassStaysZeroAfterConcert(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', -1, 0)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function backstagePassQualityCappedAt50With3DayIncrease(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49)];
        $this->updateOnce($items);

        $this->assertSame(50, $items[0]->quality);
    }

    #[Test]
    public function backstagePassQualityCappedAt50With2DayIncrease(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49)];
        $this->updateOnce($items);

        $this->assertSame(50, $items[0]->quality);
    }

    #[Test]
    public function backstagePassAt50StaysAt50(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 15, 50)];
        $this->updateOnce($items);

        $this->assertSame(50, $items[0]->quality);
    }

    #[Test]
    public function backstagePassDecreasesSellIn(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20)];
        $this->updateOnce($items);

        $this->assertSame(14, $items[0]->sellIn);
    }

    // ── Conjured Items ────────────────────────────────────────────

    #[Test]
    public function conjuredDegradesTwiceAsFastBeforeSellDate(): void
    {
        $items = [new Item('Conjured Mana Cake', 5, 10)];
        $this->updateOnce($items);

        $this->assertSame(8, $items[0]->quality);
    }

    #[Test]
    public function conjuredDegradesFourTimesAfterSellDate(): void
    {
        $items = [new Item('Conjured Mana Cake', 0, 10)];
        $this->updateOnce($items);

        $this->assertSame(6, $items[0]->quality);
    }

    #[Test]
    public function conjuredQualityNeverNegative(): void
    {
        $items = [new Item('Conjured Mana Cake', 5, 1)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function conjuredQualityNeverNegativeAfterSellDate(): void
    {
        $items = [new Item('Conjured Mana Cake', -1, 3)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function conjuredAtZeroQualityStaysAtZero(): void
    {
        $items = [new Item('Conjured Mana Cake', 5, 0)];
        $this->updateOnce($items);

        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function conjuredDecreasesSellIn(): void
    {
        $items = [new Item('Conjured Mana Cake', 3, 6)];
        $this->updateOnce($items);

        $this->assertSame(2, $items[0]->sellIn);
    }

    #[Test]
    public function conjuredWithDifferentNamePrefix(): void
    {
        $items = [new Item('Conjured Dark Blade', 5, 10)];
        $this->updateOnce($items);

        $this->assertSame(8, $items[0]->quality);
    }

    // ── Boundary / Edge Cases ─────────────────────────────────────

    #[Test]
    public function sellInTransitionFromPositiveToNegative(): void
    {
        $items = [new Item('+5 Dexterity Vest', 0, 10)];
        $this->updateOnce($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(8, $items[0]->quality);
    }

    #[Test]
    public function multipleUpdatesNormalItem(): void
    {
        $items = [new Item('Elixir of the Mongoose', 3, 8)];
        $gildedRose = new GildedRose($items);

        $gildedRose->updateQuality();
        $this->assertSame(2, $items[0]->sellIn);
        $this->assertSame(7, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(6, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(0, $items[0]->sellIn);
        $this->assertSame(5, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(3, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(-2, $items[0]->sellIn);
        $this->assertSame(1, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(-3, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function multipleUpdateBackstagePassThroughConcertDay(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 2, 20)];
        $gildedRose = new GildedRose($items);

        $gildedRose->updateQuality();
        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(23, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(0, $items[0]->sellIn);
        $this->assertSame(26, $items[0]->quality);

        $gildedRose->updateQuality();
        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    #[Test]
    public function multipleItemsProcessedIndependently(): void
    {
        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 30),
            new Item('Conjured Mana Cake', 3, 6),
        ];
        $this->updateOnce($items);

        $this->assertSame(19, $items[0]->quality);
        $this->assertSame(1, $items[1]->quality);
        $this->assertSame(80, $items[2]->quality);
        $this->assertSame(33, $items[3]->quality);
        $this->assertSame(4, $items[4]->quality);
    }

    // ── Handler Resolution / Error ────────────────────────────────

    #[Test]
    public function throwsExceptionWhenNoHandlerFound(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('No handler found for item');

        $items = [new Item('Mystery Item', 5, 5)];
        $gildedRose = new GildedRose($items, []);
        $gildedRose->updateQuality();
    }

    // ── Item __toString ───────────────────────────────────────────

    #[Test]
    public function itemToString(): void
    {
        $item = new Item('Aged Brie', 2, 25);

        $this->assertSame('Aged Brie, 2, 25', (string) $item);
    }

    #[Test]
    public function itemToStringWithNegativeSellIn(): void
    {
        $item = new Item('foo', -1, 0);

        $this->assertSame('foo, -1, 0', (string) $item);
    }

    // ── Helper ────────────────────────────────────────────────────

    /** @param list<Item> $items */
    private function updateOnce(array $items): void
    {
        (new GildedRose($items))->updateQuality();
    }
}
