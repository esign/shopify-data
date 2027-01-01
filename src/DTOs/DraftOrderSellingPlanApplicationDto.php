<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * The selling plan applied to a draft order line item, and the prices of the line
 * item when it is purchased with that selling plan.
 *
 * Based on Shopify's DraftOrderSellingPlanApplication GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/DraftOrderSellingPlanApplication
 */
class DraftOrderSellingPlanApplicationDto extends Data
{
    public function __construct(
        public ?string $sellingPlanId = null,
        public ?string $name = null,
        public ?MoneyV2Dto $basePrice = null,
        /** Union type (DraftOrderSellingPlanBillingPolicy), kept as raw array. */
        public ?array $billingPolicy = null,
        /** Union type list (DraftOrderSellingPlanPriceAdjustment), kept as raw array. */
        public ?array $priceAdjustments = null,
    ) {}
}
