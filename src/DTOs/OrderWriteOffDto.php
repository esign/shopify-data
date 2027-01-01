<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * An amount of an order's outstanding balance that the merchant has chosen not to
 * collect.
 *
 * Based on Shopify's OrderWriteOff GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/OrderWriteOff
 */
class OrderWriteOffDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $kind = null,
        public ?string $reason = null,
        public ?MoneyBagDto $currentAmountSet = null,
        /** Interface type (SalesAgreement), kept as raw array. */
        public ?array $agreement = null,
        public ?string $createdAt = null,
        public ?string $reversedAt = null,
    ) {}
}
