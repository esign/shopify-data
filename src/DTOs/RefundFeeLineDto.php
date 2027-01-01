<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * A fee refunded as part of a refund.
 *
 * Based on Shopify's RefundFeeLine GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/RefundFeeLine
 */
class RefundFeeLineDto extends Data
{
    public function __construct(
        public ?FeeLineDto $originalFeeLine = null,
        public ?int $quantity = null,
        public ?MoneyBagDto $amountSet = null,
    ) {}
}
