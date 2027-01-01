<?php

namespace Esign\ShopifyData\Enums;

/**
 * The unit of an inventory item's packed dimensions.
 *
 * @see https://shopify.dev/docs/api/admin-graphql/latest/enums/InventoryItemPackedDimensionsUnit
 */
enum InventoryItemPackedDimensionsUnit: string
{
    case CENTIMETERS = 'CENTIMETERS';
    case INCHES = 'INCHES';
}
