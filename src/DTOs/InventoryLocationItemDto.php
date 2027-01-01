<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * The quantities of an inventory item at a location.
 *
 * $onHand is summed across every bin at the location; $available, $committed and
 * $incoming are location-level quantities that aren't tracked per bin.
 *
 * Based on Shopify's InventoryLocationItem GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryLocationItem
 */
class InventoryLocationItemDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?bool $active = null,
        public ?int $available = null,
        public ?int $committed = null,
        public ?int $incoming = null,
        public ?int $onHand = null,
        public ?InventoryItemDto $inventoryItem = null,
        public ?LocationDto $location = null,
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: InventoryBinItemDto::class)]
        public ?Collection $inventoryBinItems = null,
        public ?string $createdAt = null,
    ) {}
}
