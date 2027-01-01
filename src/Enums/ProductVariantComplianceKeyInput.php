<?php

namespace Esign\ShopifyData\Enums;

/**
 * The compliance declarations that can be recorded on a product variant.
 *
 * @see https://shopify.dev/docs/api/admin-graphql/latest/enums/ProductVariantComplianceKeyInput
 */
enum ProductVariantComplianceKeyInput: string
{
    case EUDR_DDS_REFERENCE = 'EUDR_DDS_REFERENCE';
    case EUDR_EXEMPTION = 'EUDR_EXEMPTION';
    case Y081 = 'Y081';
}
