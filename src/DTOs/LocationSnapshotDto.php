<?php

namespace Esign\ShopifyData\DTOs;

use Spatie\LaravelData\Data;

/**
 * A snapshot of location details captured at a specific point in time.
 *
 * Based on Shopify's LocationSnapshot GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/LocationSnapshot
 */
class LocationSnapshotDto extends Data
{
    public function __construct(
        public ?string $name = null,
        public ?LocationAddressDto $address = null,
        public ?LocationDto $location = null,
        public ?string $snapshottedAt = null,
    ) {}
}
