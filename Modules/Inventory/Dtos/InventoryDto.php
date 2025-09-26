<?php

namespace Modules\Inventory\Dtos;

use Carbon\Carbon;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Inventory\Models\Inventory;
use Modules\Product\Dtos\ProductDto;

/**
 * Inventory dto
 */
class InventoryDto
{
    public $id;
    public $product_id;
    public $branch_offices_id;
    public $quantity;
    public $folio;
    public $sold;
    public $given;
    public $sale_price;
    public $purchase_price;
    public $revenues;
    public $date_created;

    public $product;
    public $branchOffices;
    public $unitMeasurement;
    public $provider;
    public $unit_measurements_id;
    public $providers_id;
    public $physical_status;
    public $observation;
    public $physical_status_id;

    public function __construct(Inventory $inventory)
    {
        $this->id = $inventory->id;
        $this->product_id = $inventory->product_id;
        $this->branch_offices_id = $inventory->branch_offices_id;
        $this->quantity = empty($inventory->quantity) ? 0 : $inventory->quantity;
        $this->folio = $inventory->folio;
        $this->given = empty($inventory->given) ? 0 : $inventory->given;
        $this->sold = empty($inventory->sold) ? 0 : $inventory->sold;
        $this->sale_price = $inventory->sale_price;
        $this->purchase_price = $inventory->purchase_price;
        $this->revenues = $inventory->revenues;
        $this->providers_id = $inventory->providers_id;
        $this->unit_measurements_id = $inventory->unit_measurements_id;
        $this->physical_status = $inventory->physical_status;
        $this->physical_status_id = $inventory->physical_status_id;
        $this->observation = $inventory->observation;

        $formattedDate = $inventory->date_created != null ? (new Carbon($inventory->date_created))->format('Y-m-d') : null;
        $this->date_created = $formattedDate;
        $this->product = !empty($inventory->product) ? new ProductDto($inventory->product) : null;
        $this->branchOffices = !empty($inventory->branchOffices) ? new BranchOfficeDto($inventory->branchOffices) : null;
        $this->unitMeasurement = !empty($inventory->unitMeasurement) ? $inventory->unitMeasurement : null;
        $this->provider = !empty($inventory->provider) ? $inventory->provider : null;
    }
}
