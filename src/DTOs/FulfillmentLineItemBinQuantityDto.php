<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * The quantity of a fulfillment line item picked from a bin.
 *
 * Based on Shopify's FulfillmentLineItemBinQuantity GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/FulfillmentLineItemBinQuantity
 */
class FulfillmentLineItemBinQuantityDto extends Data
{
    public function __construct(
        public ?InventoryBinDto $inventoryBin = null,
        public ?int $quantity = null,
    ) {}
}
