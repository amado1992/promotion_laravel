<?php

namespace Modules\Inventory\Repositories;
use App\Repositories\BaseRepository;
use Modules\Inventory\Models\PhysicalStatu;

class PhysicalStatusRepository extends BaseRepository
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
        return PhysicalStatu::class;
    }

    public function getAllAllowed()
    {
        return PhysicalStatu::select('id', 'key', 'name')->get();
    }
}
