<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * Represents a line item from an order that's included in a fulfillment.
 *
 * Based on Shopify's FulfillmentLineItem GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/FulfillmentLineItem
 */
class FulfillmentLineItemDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?LineItemDto $lineItem = null,
        public ?int $quantity = null,
        public ?MoneyBagDto $originalTotalSet = null,
        public ?MoneyBagDto $discountedTotalSet = null,
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: FulfillmentLineItemBinQuantityDto::class)]
        public ?Collection $binQuantities = null,
    ) {}
}
