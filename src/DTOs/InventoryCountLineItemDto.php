<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * A line item on an inventory count, tracking one inventory item in one bin.
 *
 * Based on Shopify's InventoryCountLineItem GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryCountLineItem
 */
class InventoryCountLineItemDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $productTitle = null,
        public ?string $variantTitle = null,
        public ?string $sku = null,
        public ?int $expectedQuantity = null,
        public ?int $totalCountedQuantity = null,
        public ?int $variance = null,
        public ?bool $invalidated = null,
        public ?bool $stale = null,
        public ?InventoryItemDto $inventoryItem = null,
        public ?InventoryBinItemDto $inventoryBinItem = null,
        public ?string $createdAt = null,
    ) {}
}
