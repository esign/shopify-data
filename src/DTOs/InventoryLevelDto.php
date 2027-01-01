<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * The quantities of an inventory item that are related to a specific location.
 *
 * Based on Shopify's InventoryLevel GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryLevel
 */
class InventoryLevelDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?InventoryItemDto $item = null,
        public ?LocationDto $location = null,
        /** @deprecated As of 2027-01, use $available, $incoming, $committed and $onHand on InventoryLocationItemDto instead. For damaged, quality_control, safety_stock and reserved, use InventoryBinItemDto::$quantity. */
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: InventoryQuantityDto::class)]
        public ?Collection $quantities = null,
        public ?bool $canDeactivate = null,
        public ?string $deactivationAlert = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
    ) {}
}
