<?php

namespace Modules\Product\Repositories;
use App\Repositories\BaseRepository;
use Modules\Product\Models\Brand;

class BrandRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model(): string
    {
        return Brand::class;
    }

    public function getAllAllowed()
    {
        return Brand::select('id', 'key', 'name')->get();
    }
}
