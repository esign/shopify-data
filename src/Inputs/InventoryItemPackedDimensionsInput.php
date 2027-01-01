<?php

namespace Esign\ShopifyData\Inputs;

use Esign\ShopifyData\Inputs\Base\BaseInput;

/**
 * The input fields for the packaged dimensions of an inventory item.
 *
 * Based on Shopify's InventoryItemPackedDimensionsInput GraphQL input type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/input-objects/InventoryItemPackedDimensionsInput
 */
class InventoryItemPackedDimensionsInput extends BaseInput
{
    public function __construct(
        public float $length,
        public float $width,
        public float $height,
        /** InventoryItemPackedDimensionsUnit value. */
        public string $unit,
    ) {}
}
