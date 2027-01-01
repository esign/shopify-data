<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * A fee charged on an order. Each fee line applies to one order resource.
 *
 * Based on Shopify's FeeLine GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/FeeLine
 */
class FeeLineDto extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $feeKey = null,
        public ?string $handle = null,
        public ?string $title = null,
        public ?int $quantity = null,
        public ?int $currentQuantity = null,
        public ?bool $refundByDefault = null,
        /** Union type (FeeTarget), kept as raw array. */
        public ?array $target = null,
        public ?MoneyBagDto $unitPriceSet = null,
        public ?MoneyBagDto $totalSet = null,
        public ?MoneyBagDto $currentTotalSet = null,
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: TaxLineDto::class)]
        public ?Collection $taxLines = null,
        public ?string $createdAt = null,
    ) {}
}
