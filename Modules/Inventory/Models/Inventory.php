<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\UnitMeasurement;
use Modules\Product\Models\Product;
use Modules\Provider\Models\Provider;

class Inventory extends Model
{
    public $table = 'inventories';

    protected $fillable = [
        'product_id',
        'branch_offices_id',
        'quantity',
        'sold',
        'given',
        'folio',
        'sale_price',
        'purchase_price',
        'revenues',
        'date_created',
        'user_created_id',
        'user_updated_id',
        'unit_measurements_id',
        'providers_id',
        'bar_code',
        'is_active',
        'physical_status_id',
        'observation',
        'min_stock',
        'expiration_date',
        'batch' => 'string'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'branch_offices_id' => 'integer',
        'quantity' => 'integer',
        'sale_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'revenues' => 'decimal:2',
        'folio' => 'string',
        'sold' => 'integer',
        'given' => 'integer',
        'date_created' => 'datetime:Y-m-d H:i:s',
        'user_created_id' => 'integer',
        'user_updated_id' => 'integer',
        'unit_measurements_id' => 'integer',
        'providers_id' => 'integer',
        'bar_code' => 'string',
        'is_active' => 'boolean',
        'physical_status_id' => 'integer',
        'observation' => 'string',
        'min_stock' => 'integer',
        'expiration_date' => 'datetime:Y-m-d H:i:s',
        'batch' => 'string',
    ];

    /**
     * Get the branch offices that belongs to the inventory.
     */
    public function branchOffices(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BranchOffice::class, 'branch_offices_id');
    }

    /**
     * Get the product that belongs to the inventory.
     */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function unitMeasurement(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(UnitMeasurement::class, 'unit_measurements_id');
    }

    public function provider(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Provider::class, 'providers_id');
    }

    /**
     * Get the physical status that belongs to the inventory.
     */
    public function physical_status(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PhysicalStatu::class, 'physical_status_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class, 'inventory_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($inventory) {
            $inventory->folio = createUniqueCode('I', $inventory->id, 4);
            $inventory->save();
        });
    }
}
