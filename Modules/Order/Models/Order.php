<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\BranchOffice;
use Modules\Customer\Models\Customer;
use Modules\Inventory\Models\Inventory;

class Order extends Model
{
    public $table = 'orders';
    public $appends = ['url_complete'];

    protected $fillable = [
        'customer_id',
        'inventories_id',
        'branch_offices_id',
        'quantity',
        'folio',
        'total_revenues',
        'sale_price',
        'revenues',
        'date_created',
        'user_created_id',
        'user_updated_id',
        'url_file',
        'observation',
        'total_quantity'
    ];

    protected $casts = [
        'customer_id' => 'integer',
        'inventories_id' => 'integer',
        'branch_offices_id' => 'integer',
        'quantity' => 'integer',
        'folio' => 'string',
        'date_created' => 'datetime:Y-m-d H:i:s',
        'user_created_id' => 'integer',
        'user_updated_id' => 'integer',
        'url_file' => 'string',
        'observation' => 'string',
        'total_quantity' => 'integer'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function branchOffices(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class, 'branch_offices_id');
    }

    /**
     * @return BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventories_id');
    }

    public function getUrlCompleteAttribute(): string
    {
        $url = "";
        if (!empty($this->attributes)) {
            $order = Order::query()->where('folio', $this->attributes['folio'])->first();
            if (!empty($order)) {
                $urlsComplete = [];
                $url = $order->url_file;

                if (!empty($url)) {
                    $urlsArray = explode(',', $url);

                    foreach ($urlsArray as $url) {
                        $urlsComplete[] = Storage::disk('public')->url($url);
                    }

                    $url = implode(',', $urlsComplete);
                }else {
                    $url = "";
                }
            }
        }

        return $url;
    }
}
