<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Class TemporaryFile
 * @package Modules\Common\Models
 *
 * @OA\Schema (
 *     schema = "CreateTemporaryFile",
 *     required={"file", "model"},
 *     @OA\Property (
 *          property="file",
 *          description="File to upload.",
 *          type="file",
 *          format="binary"
 *     ),
 *     @OA\Property (
 *          property="model",
 *          description="Model to which the file belongs. Possible values: ['User']",
 *          type="string"
 *     )
 * )
 */
class TemporaryFile extends Model
{
    use SoftDeletes;

    public $table = 'temporary_files';

    public $appends = ['url_complete'];

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'url',
        'name',
        'model'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'url' => 'string',
        'name' => 'string',
        'model' => 'string'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id)
    {
        if (!$id) {
            return [
                'file' => 'required|file',
                'model' => 'required'
            ];
        } else {
            return [
                'file' => 'required|file',
                'model' => 'required'
            ];
        }
    }

    public function getUrlCompleteAttribute()
    {
        return Storage::disk('public')->url($this->attributes['url']);
    }

    public static function boot()
    {
        parent::boot();

        self::deleting(function ($temporaryFile) {
            Storage::disk('public')->delete($temporaryFile->url);
        });
    }
}
