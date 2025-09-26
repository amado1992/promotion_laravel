<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    public $table = 'brands';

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
