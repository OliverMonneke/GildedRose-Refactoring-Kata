<?php

declare(strict_types=1);

namespace GildedRose;

final readonly class GildedRose
{
    /** @var list<ItemHandler> */
    private array $handlers;

    /**
     * @param list<Item> $items
     * @param list<ItemHandler>|null $handlers
     */
    public function __construct(
        private array $items,
        ?array $handlers = null,
    ) {
        $this->handlers = $handlers ?? self::defaultHandlers();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->findHandler($item)->updateQuality($item);
        }
    }

    private function findHandler(Item $item): ItemHandler
    {
        foreach ($this->handlers as $handler) {
            if ($handler->handles($item)) {
                return $handler;
            }
        }

        throw new \RuntimeException("No handler found for item: {$item->name}");
    }

    /** @return list<ItemHandler> */
    private static function defaultHandlers(): array
    {
        return [
            new SulfurasHandler(),
            new AgedBrieHandler(),
            new BackstagePassHandler(),
            new ConjuredItemHandler(),
            new NormalItemHandler(),
        ];
    }
}
