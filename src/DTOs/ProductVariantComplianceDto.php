<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * A compliance value on a product variant: a declaration recorded by the merchant or
 * an identifier Shopify derives for EU customs declarations.
 *
 * Based on Shopify's ProductVariantCompliance GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/ProductVariantCompliance
 */
class ProductVariantComplianceDto extends Data
{
    public function __construct(
        public ?string $key = null,
        public ?string $value = null,
    ) {}
}
