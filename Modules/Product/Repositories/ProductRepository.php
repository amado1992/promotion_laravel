<?php

namespace Modules\Product\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Modules\Product\Models\Product;
use App\Repositories\BaseRepository;

/**
 * Class ProductRepository
 * @package Modules\Product\Repositories
 * @version June 5, 2021, 2:16 am UTC
 */
class ProductRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'description',
        'purchase_price',
        'sale_price',
        'taxes',
        'amount',
        'minimum_amount',
        'category',
        'catalogue_id',
        'unit_measurement_id'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Product::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Product::query()->select('products.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('products.description', 'like', "%$val_search%")
                    ->orWhere('products.number', 'like', "%$val_search%")
                    ->orWhere('products.name', 'like', "%$val_search%")
                    ->orWhere('products.material_description', 'like', "%$val_search%")
                    ->orWhere('products.brand', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                $val[0] = 'products.' . $val[0];
                $filter_new[] = $val;
            }
        }

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function createEntity($input)
    {
        return Product::create($input);
    }

    public function updateEntity($input, $id)
    {
        $product = Product::find($id);
        $product->fill($input);
        $product->save();

        return $product;
    }

    /**
     * @param $search
     * @param $productIds
     * @param $branchOfficesId
     * @return LengthAwarePaginator
     */
    public function indexSearch($search, $productIds, $branchOfficesId): LengthAwarePaginator
    {
        $search = urldecode($search);
        $search = trim($search);

        $query = Product::query()->select(['products.*', 'inventories.id as inventories_id',
            'inventories.branch_offices_id', 'inventories.date_created', 'inventories.folio',
            'inventories.quantity as stock', 'inventories.sale_price', 'unit_measurements.symbol as unit_symbol'])
            ->join('inventories', 'products.id', '=', 'inventories.product_id')
            ->join('branch_offices', 'branch_offices.id', '=', 'inventories.branch_offices_id')
            ->join('unit_measurements', 'unit_measurements.id', '=', 'inventories.unit_measurements_id')
            ->where('inventories.branch_offices_id', '=', $branchOfficesId);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('products.description', 'like', "%$search%")
                    ->orWhere('products.number', 'like', "%$search%")
                    ->orWhere('products.material_description', 'like', "%$search%")
                    ->orWhere('products.name', 'like', "%$search%")
                    ->orWhere('inventories.bar_code', 'like', "%$search%");;
            });

            return $query->paginate(50);
        }

        if (!empty($productIds)) {
            $query->whereIn('inventories.id', $productIds);

            return $query->paginate(50);
        }

        return $query->paginate(50);
    }

    /**
     * @param $search
     * @param $productIds
     * @return LengthAwarePaginator
     */
    public function indexSearchGeneral($search, $productIds): LengthAwarePaginator
    {
        $search = urldecode($search);
        $search = trim($search);

        $query = Product::query()->select('products.*');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('products.description', 'like', "%$search%")
                    ->orWhere('products.number', 'like', "%$search%")
                    ->orWhere('products.name', 'like', "%$search%")
                    ->orWhere('products.material_description', 'like', "%$search%");
            });

            return $query->paginate(50);
        }

        if (!empty($productIds)) {
            $query->whereIn('products.id', $productIds);

            return $query->paginate(50);
        }

        return $query->paginate(50);
    }
}
