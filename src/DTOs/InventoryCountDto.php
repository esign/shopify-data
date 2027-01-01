<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * A stock count at a location.
 *
 * Based on Shopify's InventoryCount GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryCount
 */
class InventoryCountDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $title = null,
        public ?string $status = null,
        public ?string $note = null,
        /** @var string[]|null */
        public ?array $tags = null,
        public ?LocationSnapshotDto $locationSnapshot = null,
        /** Object type (StaffMember), kept as raw array. */
        public ?array $createdBy = null,
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: InventoryCountLineItemDto::class)]
        public ?Collection $lineItems = null,
        public ?CountDto $lineItemsCount = null,
        public ?string $compareDigest = null,
        public ?string $plannedAt = null,
        public ?string $startedAt = null,
        public ?string $closedAt = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
    ) {}
}
