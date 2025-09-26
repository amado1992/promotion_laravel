<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Modules\Customer\Models\Customer;
use Modules\Inventory\Models\Inventory;

/**
 * Class Product
 * @package Modules\Product\Models
 *
 * @OA\Schema (
 *      schema="CreateProduct",
 *      required={"description", "purchase_price", "sale_price", "taxes", "amount", "minimum_amount", "category",
 *                "catalogue_id", "unit_measurement_id"},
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
 *          property="catalogue_id",
 *          description="catalogue_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="unit_measurement_id",
 *          description="unit_measurement_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateProduct",
 *      required={"description", "purchase_price", "sale_price", "taxes", "amount", "minimum_amount", "category",
 *                "catalogue_id", "unit_measurement_id"},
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
 *          property="catalogue_id",
 *          description="catalogue_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="unit_measurement_id",
 *          description="unit_measurement_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 */
class Product extends Model
{
    public $table = 'products';
    public $appends = ['url_complete'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'name',
        'description',
        'material_description',
        'categorys_id',
        'brands_id',
        'url_image'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'name' => 'string',
        'description' => 'string',
        'material_description' => 'string',
        'categorys_id' => 'integer',
        'brands_id' => 'integer',
        'url_image' => 'string'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id): array
    {
        return [];
    }

    /**
     * The customers that belong to the product.
     */
    public function customers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'orders', 'product_id', 'customer_id');
    }

    /**
     * Get the inventories for the product.
     */
    public function inventories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Inventory::class, 'product_id');
    }

    /**
     * @return BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brands_id');
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorys_id');
    }

    public function getUrlCompleteAttribute(): string
    {
        $url = "";
        if (!empty($this->attributes['url_image'])) {
            $url = Storage::disk('public')->url($this->attributes['url_image']);
        }

        return $url;
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($product) {
            $start = 'P';
            $product->number = createUniqueCode($start, $product->id);
            $product->save();
        });
    }
}
