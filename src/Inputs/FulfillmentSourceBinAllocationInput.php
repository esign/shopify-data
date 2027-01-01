<?php

namespace Esign\ShopifyData\Inputs;

use Esign\ShopifyData\Inputs\Base\BaseInput;

/**
 * The input fields for the quantity of a fulfillment order line item that was picked
 * from a bin.
 *
 * Based on Shopify's FulfillmentSourceBinAllocationInput GraphQL input type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/input-objects/FulfillmentSourceBinAllocationInput
 */
class FulfillmentSourceBinAllocationInput extends BaseInput
{
    public function __construct(
        public string $fulfillmentOrderLineItemId,
        public int $quantity,
        /** When omitted, the location's default bin is used. */
        public ?string $binId = null,
    ) {}
}
