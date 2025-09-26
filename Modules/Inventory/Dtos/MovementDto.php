<?php

namespace Modules\Inventory\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Inventory\Models\Movement;
use Modules\User\Dtos\UserDto;

/**
 * Class MovementDto
 * @package Modules\Inventory\Dtos
 *
 * @OA\Schema (
 *      schema="MovementDto",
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
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="amount",
 *          description="amount",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="balance",
 *          description="balance",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="observation",
 *          description="observation",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="motive_movement",
 *          description="motive_movement",
 *          ref="#/components/schemas/MotiveMovementDto"
 *      ),
 *      @OA\Property (
 *          property="user",
 *          description="user",
 *          ref="#/components/schemas/UserDto"
 *      ),
 *      @OA\Property (
 *          property="purchase",
 *          description="purchase",
 *          ref="#/components/schemas/PurchaseDto"
 *      ),
 *      @OA\Property (
 *          property="invoice",
 *          description="invoice",
 *          ref="#/components/schemas/InvoiceDto"
 *      )
 * )
 */
class MovementDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $date;
    public $amount;
    public $balance;
    public $observation;
    public $motive_movement;
    public $user;
    public $inventory;
    public $motive_movement_id;
    public $inventory_id;

    public function __construct(Movement $movement)
    {
        $this->id = $movement->id;
        $this->number = $movement->number;
        $this->date = $movement->date;
        $this->amount = $movement->amount;
        $this->balance = $movement->balance;
        $this->observation = $movement->observation;
        $this->motive_movement = new MotiveMovementDto($movement->motiveMovement);
        $this->user = new UserDto($movement->user);
        $this->inventory = new InventoryDto($movement->inventory);
        $this->motive_movement_id = $movement->motive_movement_id;
        $this->inventory_id = $movement->inventory_id;
    }
}
