<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * The effective membership of a product in a collection, either as a whole product
 * (CollectionProductMembership) or as a set of included variants
 * (CollectionProductVariantMembership).
 *
 * Based on Shopify's CollectionMembership GraphQL interface.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/interfaces/CollectionMembership
 */
class CollectionMembershipDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?CollectionDto $collection = null,
        public ?ProductDto $product = null,
        /** Only available on CollectionProductVariantMembership. */
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: ProductVariantDto::class)]
        public ?Collection $variants = null,
        public ?string $createdAt = null,
    ) {}
}
