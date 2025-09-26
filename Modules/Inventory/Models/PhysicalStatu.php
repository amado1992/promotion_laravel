<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PhysicalStatu extends Model
{
    public $table = 'physical_status';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'key',
        'name'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'key' => 'string',
        'name' => 'string'
    ];
}
