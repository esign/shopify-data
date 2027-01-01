<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * An active fee configuration that applies to a product variant.
 *
 * Based on Shopify's ApplicableFee GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/ApplicableFee
 */
class ApplicableFeeDto extends Data
{
    public function __construct(
        public ?MoneyV2Dto $amount = null,
        public ?FeeConfigurationDto $feeConfiguration = null,
        public ?string $source = null,
    ) {}
}
