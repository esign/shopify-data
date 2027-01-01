<?php

namespace Esign\ShopifyData\DTOs;

use Esign\ShopifyData\Casts\NodesToCollectionOfModelsCaster;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

/**
 * Fee settings and configurations scoped to a market.
 *
 * Based on Shopify's MarketFees GraphQL type.
 *
 * @see https://shopify.dev/api/admin-graphql/latest/objects/MarketFees
 */
class MarketFeesDto extends Data
{
    public function __construct(
        #[WithCast(NodesToCollectionOfModelsCaster::class, model: FeeConfigurationDto::class)]
        public ?Collection $feeConfigurations = null,
    ) {}
}
