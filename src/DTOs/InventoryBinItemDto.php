<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * The quantity of an inventory item stored in a bin.
 *
 * Based on Shopify's InventoryBinItem GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryBinItem
 */
class InventoryBinItemDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?InventoryBinDto $inventoryBin = null,
        public ?InventoryItemDto $inventoryItem = null,
        public ?int $quantity = null,
        public ?string $createdAt = null,
    ) {}
}
