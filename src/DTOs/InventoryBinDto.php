<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * A physical container (bin) at a location where inventory is stored.
 *
 * Based on Shopify's InventoryBin GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/InventoryBin
 */
class InventoryBinDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $barcode = null,
        public ?string $note = null,
        public ?bool $isAvailableForSale = null,
        public ?bool $isDefault = null,
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: InventoryBinItemDto::class)]
        public ?Collection $inventoryBinItems = null,
        public ?string $createdAt = null,
    ) {}
}
