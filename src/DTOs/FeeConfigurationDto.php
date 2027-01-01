<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * A native fee that a merchant configures. It produces fee lines at checkout and
 * isn't itself a charge.
 *
 * Based on Shopify's FeeConfiguration GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/FeeConfiguration
 */
class FeeConfigurationDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $title = null,
        public ?string $handle = null,
        public ?string $status = null,
        public ?MoneyV2Dto $amount = null,
        public ?bool $amountVariesByTarget = null,
        public ?MoneyV2Dto $minTargetAmount = null,
        public ?MoneyV2Dto $maxTargetAmount = null,
        /** Union type (FeeAppliesTo), kept as raw array. */
        public ?array $appliesTo = null,
        /** Union type (FeeEligibility), kept as raw array. */
        public ?array $eligibility = null,
        public ?bool $refundByDefault = null,
        public ?string $createdAt = null,
    ) {}
}
