<?php

namespace Modules\Product\Dtos;

use Modules\Common\Dtos\CatalogueDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Common\Dtos\UnitMeasurementDto;
use Modules\Product\Models\Product;

/**
 * Class ProductDto
 * @package Modules\Product\Dtos
 *
 * @OA\Schema (
 *      schema="ProductDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="purchase_price",
 *          description="purchase_price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="sale_price",
 *          description="sale_price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="taxes",
 *          description="taxes",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount",
 *          description="amount",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="minimum_amount",
 *          description="minimum_amount",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="category",
 *          description="category",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="catalogue",
 *          description="catalogue",
 *          ref="#/components/schemas/CatalogueDto"
 *      ),
 *      @OA\Property (
 *          property="unit_measurement",
 *          description="unit_measurement",
 *          ref="#/components/schemas/UnitMeasurementDto"
 *      )
 * )
 */
class ProductDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $name;
    public $description;
    public $material_description;
    public $category;
    public $brand;
    public $url_complete;
    public $inventories;
    public $categorys_id;
    public $brands_id;

    public function __construct(Product $product)
    {
        $this->id = $product->id;
        $this->number = $product->number;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->material_description = $product->material_description;
        $this->category = $product->category;
        $this->brand = $product->brand;
        $this->url_complete = $product->url_complete;
        $this->brands_id = $product->brands_id;
        $this->categorys_id = $product->categorys_id;

        $this->inventories = $product->inventories;
    }
}
