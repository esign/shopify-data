<?php

namespace Esign\ShopifyData\Inputs;

use Esign\ShopifyData\Inputs\Base\BaseInput;
use Spatie\LaravelData\Support\Transformation\TransformationContext;
use Spatie\LaravelData\Support\Transformation\TransformationContextFactory;

/**
 * The input fields for a compliance declaration on a product variant.
 *
 * Based on Shopify's ProductVariantComplianceInput GraphQL input type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/input-objects/ProductVariantComplianceInput
 */
class ProductVariantComplianceInput extends BaseInput
{
    public function __construct(
        /** ProductVariantComplianceKeyInput value. */
        public string $key,
        /** Null removes the declaration, so it is always sent explicitly. */
        public ?string $value = null,
    ) {}

    public function transform(
        null|TransformationContextFactory|TransformationContext $transformationContext = null,
    ): array {
        return ['key' => $this->key, 'value' => $this->value];
    }
}
