<?php

namespace Esign\ShopifyData\Inputs\Base;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Support\Transformation\TransformationContext;
use Spatie\LaravelData\Support\Transformation\TransformationContextFactory;

/**
 * Base Input class for all Shopify Input objects.
 *
 * This abstract class provides a foundation for all Input objects
 * used in GraphQL mutations. It extends Spatie's Data class to provide
 * type safety, validation, and extensibility features.
 *
 * All Input objects in this package can be extended in individual Shopify apps
 * to add custom properties or override methods as needed.
 */
abstract class BaseInput extends Data
{
    /**
     * Filters out null values only, so optional fields are omitted from GraphQL
     * variables while falsy values (false, 0, '') are preserved. Done here rather
     * than in toArray() because nested inputs are serialized through transform().
     */
    public function transform(
        null|TransformationContextFactory|TransformationContext $transformationContext = null,
    ): array {
        return array_filter(parent::transform($transformationContext), fn ($value) => $value !== null);
    }
}
