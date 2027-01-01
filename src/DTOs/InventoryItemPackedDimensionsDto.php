<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * The packaged dimensions of an inventory item.
 *
 * Based on Shopify's InventoryItemPackedDimensions GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryItemPackedDimensions
 */
class InventoryItemPackedDimensionsDto extends Data
{
    public function __construct(
        public ?float $length = null,
        public ?float $width = null,
        public ?float $height = null,
        public ?string $unit = null,
    ) {}
}
