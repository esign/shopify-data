<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * A fee that checkout charges on a draft order, such as a handling fee.
 *
 * Based on Shopify's DraftOrderFeeLine GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/DraftOrderFeeLine
 */
class DraftOrderFeeLineDto extends Data
{
    public function __construct(
        public ?string $feeKey = null,
        public ?string $handle = null,
        public ?string $title = null,
        public ?int $quantity = null,
        /** Union type (DraftOrderFeeLineTarget), kept as raw array. */
        public ?array $target = null,
        public ?MoneyBagDto $unitPriceSet = null,
        public ?MoneyBagDto $totalSet = null,
    ) {}
}
