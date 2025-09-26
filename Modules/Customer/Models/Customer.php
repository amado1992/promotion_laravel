<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Modules\Common\Models\Cologne;
use Modules\Common\Models\Country;
use Modules\Common\Models\FiscalRegimen;
use Modules\Common\Models\Location;
use Modules\Common\Models\Municipality;
use Modules\Common\Models\PaymentFormat;
use Modules\Common\Models\PaymentMethod;
use Modules\Common\Models\PostalCode;
use Modules\Common\Models\StateCountry;
use Modules\Common\Models\UseCFDI;
use Modules\Inventory\Models\Inventory;
use Modules\Order\Models\Order;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Customer
 * @package Modules\Customer\Models
 *
 * @OA\Schema (
 *      schema="CreateCustomer",
 *      required={"reason_social", "rfc", "email", "cellphone", "contact_email", "fiscal_regimen_id", "use_cfdi_id",
 *                "payment_method_id", "payment_format_id", "cologne_id", "location_id", "municipality_id",
 *                "state_country_id", "country_id", "postal_code_id"},
 *      @OA\Property (
 *          property="reason_social",
 *          description="reason_social",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="rfc",
 *          description="rfc",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="cellphone",
 *          description="cellphone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="street",
 *          description="street",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="interior_number",
 *          description="interior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="exterior_number",
 *          description="exterior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_term",
 *          description="payment_term",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="contact_name",
 *          description="contact_name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="contact_email",
 *          description="contact_email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="contact_phone",
 *          description="contact_phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="fiscal_regimen_id",
 *          description="fiscal_regimen_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="use_cfdi_id",
 *          description="use_cfdi_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_method_id",
 *          description="payment_method_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_format_id",
 *          description="payment_format_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="cologne_id",
 *          description="cologne_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="location_id",
 *          description="location_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="municipality_id",
 *          description="municipality_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="state_country_id",
 *          description="state_country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="country_id",
 *          description="country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="postal_code_id",
 *          description="postal_code_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateCustomer",
 *      required={"reason_social", "rfc", "email", "cellphone", "contact_email", "fiscal_regimen_id", "use_cfdi_id",
 *                "payment_method_id", "payment_format_id", "cologne_id", "location_id", "municipality_id",
 *                "state_country_id", "country_id", "postal_code_id"},
 *      @OA\Property (
 *          property="reason_social",
 *          description="reason_social",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="rfc",
 *          description="rfc",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="cellphone",
 *          description="cellphone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="street",
 *          description="street",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="interior_number",
 *          description="interior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="exterior_number",
 *          description="exterior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_term",
 *          description="payment_term",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="contact_name",
 *          description="contact_name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="contact_email",
 *          description="contact_email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="contact_phone",
 *          description="contact_phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="fiscal_regimen_id",
 *          description="fiscal_regimen_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="use_cfdi_id",
 *          description="use_cfdi_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_method_id",
 *          description="payment_method_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_format_id",
 *          description="payment_format_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="cologne_id",
 *          description="cologne_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="location_id",
 *          description="location_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="municipality_id",
 *          description="municipality_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="state_country_id",
 *          description="state_country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="country_id",
 *          description="country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="postal_code_id",
 *          description="postal_code_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 */
class Customer extends Model
{
    public $table = 'customers';
    public $appends = ['inline_address'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'reason_social',
        'rfc',
        'email',
        'cellphone',
        'phone',
        'street',
        'interior_number',
        'exterior_number',
        'payment_term',
        'contact_name',
        'contact_email',
        'contact_phone',
        'fiscal_regimen_id',
        'use_cfdi_id',
        'payment_method_id',
        'payment_format_id',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'rfc' => 'string',
        'email' => 'string',
        'cellphone' => 'string',
        'phone' => 'string',
        'street' => 'string',
        'interior_number' => 'string',
        'exterior_number' => 'string',
        'payment_term' => 'integer',
        'contact_name' => 'string',
        'contact_email' => 'string',
        'contact_phone' => 'string',
        'fiscal_regimen_id' => 'integer',
        'use_cfdi_id' => 'integer',
        'payment_method_id' => 'integer',
        'payment_format_id' => 'integer',
        'cologne_id' => 'integer',
        'location_id' => 'integer',
        'municipality_id' => 'integer',
        'state_country_id' => 'integer',
        'country_id' => 'integer',
        'postal_code_id' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @param $rfc
     * @return array
     */
    public static function rules($id, $rfc): array
    {
        return [];
    }

    public function fiscalRegimen(): BelongsTo
    {
        return $this->belongsTo(FiscalRegimen::class, 'fiscal_regimen_id');
    }

    public function useCFDI(): BelongsTo
    {
        return $this->belongsTo(UseCFDI::class, 'use_cfdi_id');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function paymentFormat(): BelongsTo
    {
        return $this->belongsTo(PaymentFormat::class, 'payment_format_id');
    }

    public function cologne(): BelongsTo
    {
        return $this->belongsTo(Cologne::class, 'cologne_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

    public function stateCountry(): BelongsTo
    {
        return $this->belongsTo(StateCountry::class, 'state_country_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function postalCode(): BelongsTo
    {
        return $this->belongsTo(PostalCode::class, 'postal_code_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Inventory::class, 'orders', 'customer_id', 'inventories_id');
    }

    /**
     * The products that belong to the customer.
     */
    public function orderProducts(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function getInlineAddressAttribute(): string
    {
        $_postalCode = $this->postalCode()->get();
        $_cologne = $this->cologne()->get();
        $_location = $this->location()->get();
        $_municipality = $this->municipality()->get();
        $_stateCountry = $this->stateCountry()->get();
        $_country = $this->country()->get();


        $postalCode = !empty($_postalCode) ? $_postalCode[0]->code : "";
        $cologne = !empty($_cologne) ? $_cologne[0]->name : "";
        $location = !empty($_location) ? $_location[0]->name : "";
        $municipality = !empty($_municipality) ? $_municipality[0]->name : "";
        $state = !empty($_stateCountry) ? $_stateCountry[0]->name : "";
        $country = !empty($_country) ? $_country[0]->name : "";

        return implode(', ', array_filter([
            // Part 1
            trim(implode(' ', array_filter([
                $this->street,
                $this->exterior_number,
                $this->interior_number ? 'Int. ' . $this->interior_number : ""
            ]))),

            // Part 2
            'Col. ' . $cologne,

            // Part 3
            'CP ' . $postalCode,

            // Part 4 (opcional)
            $location,

            // Part 5
            $municipality,

            // Part 6
            $state,

            // Part 7 (opcional)
            $country
        ]));
    }
}
