<?php

namespace Modules\Order\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\TemporaryFile;
use Modules\Customer\Models\Customer;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Models\Movement;
use Modules\Order\Exports\OrdersExport;
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;

/**
 * Class Order Repository
 */
class OrderRepository extends BaseRepository
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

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
        return Order::class;
    }

    /**
     * Create order
     * @param $input
     * @return Order
     */
    public function createEntity($input): Order
    {
        $order = Order::query()->orderBy('id', 'desc')->first();
        $result = new Order();

        if (empty($order)) {
            $id = 0;
        } else {
            $id = $order->id;
        }

        $input['folio'] = createUniqueCode('O', $id, 4);

        $input['user_created_id'] = Auth::user()->id;
        $input['user_updated_id'] = Auth::user()->id;

        $dateCurrent = Carbon::now();
        $input['date_created'] = $dateCurrent->toDateTimeString();

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $input['inventories_id'] = $product['inventories_id'];
                $input['quantity'] = $product['amount'];
                $input['sale_price'] = $product['price'];
                $input['revenues'] = $product['total'];
                $result = Order::create($input);

                $inventory = Inventory::query()->find($input['inventories_id']);

                if (!empty($inventory)) {
                    $inventory->sold += $product['amount'];
                    $inventory->quantity -= $product['amount'];
                    $inventory->fill((array)$inventory);
                    $inventory->save();

                    $this->subtractionMotiveMovement($product['amount'], $inventory->quantity, $inventory->id, $result->id);
                }
            }
        }

        return $result;
    }

    /**
     * Update order
     * @param $input
     * @param $id
     * @return mixed
     */
    public function updateEntity($input, $id)
    {
        $orderProductNotDeleteIds = [];
        $result = new Order();

        $input['user_updated_id'] = Auth::user()->id;

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $input['inventories_id'] = $product['inventories_id'];
                $input['quantity'] = $product['amount'];
                $input['sale_price'] = $product['price'];
                $input['revenues'] = $product['total'];

                $order = Order::query()->where('folio', $id)
                    ->where('inventories_id', $product['inventories_id'])
                    ->first();

                $inventory = Inventory::query()->find($product['inventories_id']);

                if ($order) {
                    if (!empty($inventory)) {
                        $sold = abs($inventory->sold - $order->quantity + $product['amount']);
                        $quantity = abs($inventory->quantity + $order->quantity - $product['amount']);

                        $inventory->sold = $sold;
                        $inventory->quantity = $quantity;
                        $inventory->fill((array)$inventory);
                        $inventory->save();

                        $this->subtractionMotiveMovement($product['amount'], $inventory->quantity, $inventory->id, $order->id);

                        $order->fill($input);
                        $order->save();
                        $orderProductNotDeleteIds[] = $product['inventories_id'];
                    }
                } else {
                    if (!empty($inventory)) {
                        $order = Order::query()->where('folio', $id)->first();
                        $input['date_created'] = $order->created_at;
                        $result = Order::create($input);
                        $orderProductNotDeleteIds[] = $product['inventories_id'];

                        $inventory->sold += $product['amount'];
                        $inventory->quantity -= $product['amount'];
                        $inventory->fill((array)$inventory);
                        $inventory->save();

                        $this->subtractionMotiveMovement($product['amount'], $inventory->quantity, $inventory->id, $result->id);
                    }
                }
            }
        }

        // Update inventory by removing a product from the order

        $products = Order::query()->where('folio', $id)
            ->whereNotIn('inventories_id', $orderProductNotDeleteIds)
            ->get();

        foreach ($products as $value) {
            $inventoryDelete = Inventory::query()->find($value->inventories_id);
            if (!empty($inventoryDelete)) {
                $inventoryDelete->sold = abs($inventoryDelete->sold - $value->quantity);
                $inventoryDelete->quantity = abs($inventoryDelete->quantity + $value->quantity);
                $inventoryDelete->fill((array)$inventoryDelete);
                $inventoryDelete->save();
            }
        }

        Order::query()->where('folio', $id)
            ->whereNotIn('inventories_id', $orderProductNotDeleteIds)
            ->delete();

        return $result;
    }

    /**
     * List order
     * @param array $filter
     * @param string $orderBy
     * @param string $direction
     * @param int $paginate
     * @return mixed
     */
    public function filterOrders(array $filter = [], string $orderBy = 'date_created', string $direction = 'desc', int $paginate = 10)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    /**
     * Filter orders
     */
    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = Order::with(['customer', 'branchOffices', 'customer.orderProducts.inventory.product', 'customer.orderProducts.inventory.unitMeasurement', 'inventory.provider'])
            ->select('folio', 'date_created', 'customer_id', 'branch_offices_id', 'url_file', 'total_quantity', 'total_revenues', 'observation')
            ->groupBy('folio', 'date_created', 'customer_id', 'branch_offices_id', 'url_file', 'total_quantity', 'total_revenues', 'observation');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $query = $query->where(function ($query) use ($val_search) {
                $query->whereHas('customer', function ($query) use ($val_search) {
                    $query->where('reason_social', 'like', '%' . $val_search . '%');
                })->orWhereHas('branchOffices', function ($query) use ($val_search) {
                    $query->where('name', 'like', '%' . $val_search . '%');
                })->orWhereHas('inventory.provider', function ($query) use ($val_search) {
                    $query->where('reason_social', 'like', '%' . $val_search . '%');
                });
            })->orWhere('orders.folio', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'customer_id' && $val[0] != 'providers_id') {
                    $val[0] = 'orders.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_customer_id = existFieldInFilter('customer_id', $filter, $val_customer_id);
            if ($exist_customer_id) {
                $query->whereHas('customer', function ($query) use ($val_customer_id) {
                    $query->where('id', '=', $val_customer_id);
                });
            }

            $exist_providers_id = existFieldInFilter('providers_id', $filter, $val_providers_id);
            if ($exist_providers_id) {
                $query->whereHas('inventory.provider', function ($query) use ($val_providers_id) {
                    $query->where('id', '=', $val_providers_id);
                });
            }
        }

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function allExportExcel($filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10): string
    {
        $query = $this->queryBuildExcel($filter, $orderBy, $direction);

        $name = 'Ordenes-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new OrdersExport($query))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'OrdersExport']);

        return Storage::disk('public')->url($url);
    }

    /**
     * Filter orders
     */
    public function queryBuildExcel($filter, $orderBy, $direction)
    {
        $query = Order::with(['customer', 'branchOffices', 'inventory.provider']);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $query = $query->where(function ($query) use ($val_search) {
                $query->whereHas('customer', function ($query) use ($val_search) {
                    $query->where('reason_social', 'like', '%' . $val_search . '%');
                })->orWhereHas('branchOffices', function ($query) use ($val_search) {
                    $query->where('name', 'like', '%' . $val_search . '%');
                })->orWhereHas('inventory.provider', function ($query) use ($val_search) {
                    $query->where('reason_social', 'like', '%' . $val_search . '%');
                });
            })->orWhere('orders.folio', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'customer_id' && $val[0] != 'providers_id') {
                    $val[0] = 'orders.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_customer_id = existFieldInFilter('customer_id', $filter, $val_customer_id);
            if ($exist_customer_id) {
                $query->whereHas('customer', function ($query) use ($val_customer_id) {
                    $query->where('id', '=', $val_customer_id);
                });
            }

            $exist_providers_id = existFieldInFilter('providers_id', $filter, $val_providers_id);
            if ($exist_providers_id) {
                $query->whereHas('inventory.provider', function ($query) use ($val_providers_id) {
                    $query->where('id', '=', $val_providers_id);
                });
            }
        }

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    /**
     * Get the 5 branches with the most ordered products
     */
    public function topBranchOffices(): \Illuminate\Http\JsonResponse
    {
        // Get the 5 branches with the most ordered products
        $topBranchOffices = Order::query()
            ->select('branch_offices.name', DB::raw('COUNT(DISTINCT orders.folio) as total_orders'))
            ->join('branch_offices', 'branch_offices.id', '=', 'orders.branch_offices_id')
            ->groupBy('branch_offices.id', 'branch_offices.name')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        $branchOffices = [];
        $totalOrders = [];

        foreach ($topBranchOffices as $value) {
            $branchOffices[] = $value->name;
            $totalOrders[] = $value->total_orders;
        }

        return response()->json([
            'branchOffices' => $branchOffices,
            'totalOrders' => $totalOrders
        ]);
    }

    /**
     * Get the 5 products with the most ordered products
     */
    public function topProducts(): \Illuminate\Http\JsonResponse
    {
        // Get the 5 products with the most ordered products
        $topProducts = Order::query()
            ->select('products.number', DB::raw('SUM(orders.quantity) as total_products'))
            ->join('inventories', 'inventories.id', '=', 'orders.inventories_id')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->groupBy('orders.inventories_id', 'products.number')
            ->limit(5)
            ->orderByDesc('total_products')
            ->get();

        $products = [];
        $totalProducts = [];

        foreach ($topProducts as $value) {
            $products[] = $value->number;
            $totalProducts[] = $value->total_products;
        }

        return response()->json([
            'products' => $products,
            'totalProducts' => $totalProducts
        ]);
    }

    /**
     * Get totals
     */
    public function totals(): \Illuminate\Http\JsonResponse
    {
        $countOrder = Order::query()->select("orders.folio")->distinct()->get()->count();
        $countBranchOffice = BranchOffice::query()->count();
        $countCustomer = Customer::query()->count();
        $countProducts = Product::query()->count();
        return response()->json([
            'countOrder' => $countOrder,
            'countBranchOffice' => $countBranchOffice,
            'countCustomer' => $countCustomer,
            'countProducts' => $countProducts
        ]);
    }

    public function subtractionMotiveMovement($amount, $quantity, $id, $orders_id): void
    {
        $motive = MotiveMovement::query()->where('operation', '=', 'SUBTRACTION')->first();
        $motiveMovementId = !empty($motive) ? $motive->id : null;

        $dateCurrent = Carbon::now();

        Movement::create([
            'date' => $dateCurrent->toDateString(),
            'amount' => $amount,
            'balance' => $quantity,
            'observation' => '',
            'inventory_id' => $id,
            'motive_movement_id' => $motiveMovementId,
            'user_id' => Auth::user()->id,
            'orders_id' => $orders_id
        ]);

    }

    public function pdfOrder($folio)
    {
        $order = Order::query()->select('orders.folio', 'orders.date_created', 'orders.total_quantity', 'orders.total_revenues',
            'orders.observation', 'branch_offices.name as sucursal', 'products.name as product_name', 'products.number as product_number',
            'products.description as product_description', 'orders.sale_price', 'orders.revenues', 'orders.quantity',
            'customers.reason_social as customer_name', 'customers.id as customer_id', 'customers.email as customer_email',
            'customers.cellphone as customer_cellphone', 'customers.phone as customer_phone', 'branch_offices.name as branch_office_name',
            'branch_offices.email as branch_office_email', 'branch_offices.phone as branch_office_phone', 'branch_offices.whatsapp as branch_office_whatsapp')
            ->join('branch_offices', 'branch_offices.id', '=', 'orders.branch_offices_id')
            ->join('inventories', 'inventories.id', '=', 'orders.inventories_id')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->where('orders.folio', '=', $folio)
            ->get();

        return $order;
    }

}

