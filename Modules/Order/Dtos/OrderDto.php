<?php

namespace Modules\Order\Dtos;

use Carbon\Carbon;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Inventory\Dtos\InventoryDto;
use Modules\Order\Models\Order;

/**
 * Order dto
 */
class OrderDto
{
    use JsonSerializeTrait;

    public $id;
    public $customerId;
    public $inventories_id;
    public $branchOfficesId;
    public $quantity;
    public $folio;
    public $dateCreated;

    public $inventory;
    public $branchOffices;

    public function __construct(Order $order)
    {
        $this->id = $order->id;
        $this->customerId = $order->customer_id;
        $this->inventories_id = $order->inventories_id;
        $this->branchOfficesId = $order->branch_offices_id;
        $this->quantity = $order->quantity;
        $this->folio = $order->folio;

        $formattedDate = $order->date_created != null ? (new Carbon($order->date_created))->format('Y-m-d') : null;
        $this->dateCreated = $formattedDate;
        $this->inventory = new InventoryDto($order->inventory);
        $this->branchOffices = new BranchOfficeDto($order->branchOffices);
    }
}
