<?php

namespace Esign\ShopifyData\Tests\Unit;

use Esign\ShopifyData\Enums\WeightUnit;
use Esign\ShopifyData\Inputs\Base\BaseInput;
use Esign\ShopifyData\Inputs\InventoryItemInput;
use Esign\ShopifyData\Inputs\InventoryItemMeasurementInput;
use Esign\ShopifyData\Inputs\MetafieldInput;
use Esign\ShopifyData\Inputs\ProductVariantComplianceInput;
use Esign\ShopifyData\Inputs\ProductVariantsBulkInput;
use Esign\ShopifyData\Inputs\WeightInput;
use Esign\ShopifyData\Tests\TestCase;

class BaseInputTest extends TestCase
{
    public function test_to_array_omits_null_values(): void
    {
        $input = new FakeInput(title: 'Snowboard');

        $this->assertSame(['title' => 'Snowboard'], $input->toArray());
    }

    public function test_to_array_preserves_falsy_non_null_values(): void
    {
        $input = new FakeInput(
            title: '',
            published: false,
            position: 0,
        );

        $this->assertSame([
            'title' => '',
            'published' => false,
            'position' => 0,
        ], $input->toArray());
    }

    public function test_nested_inputs_omit_null_values(): void
    {
        $input = new ProductVariantsBulkInput(
            inventoryItem: new InventoryItemInput(
                measurement: new InventoryItemMeasurementInput(
                    weight: new WeightInput(value: 1.5, unit: WeightUnit::KILOGRAMS),
                ),
            ),
            metafields: [new MetafieldInput(key: 'material')],
        );

        $this->assertSame([
            'inventoryItem' => [
                'measurement' => ['weight' => ['value' => 1.5, 'unit' => 'KILOGRAMS']],
            ],
            'metafields' => [['key' => 'material']],
        ], $input->toArray());
    }

    public function test_compliance_null_value_is_kept_when_nested(): void
    {
        $input = new ProductVariantsBulkInput(
            id: 'gid://shopify/ProductVariant/1',
            compliance: [new ProductVariantComplianceInput(key: 'EUDR_EXEMPTION')],
        );

        $this->assertSame([
            'id' => 'gid://shopify/ProductVariant/1',
            'compliance' => [['key' => 'EUDR_EXEMPTION', 'value' => null]],
        ], $input->toArray());
    }
}

class FakeInput extends BaseInput
{
    public function __construct(
        public ?string $title = null,
        public ?bool $published = null,
        public ?int $position = null,
    ) {}
}
