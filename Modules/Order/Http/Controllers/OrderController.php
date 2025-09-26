<?php

namespace Modules\Order\Http\Controllers;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Models\Movement;
use Modules\Order\Http\Requests\OrderRequest;
use Modules\Order\Models\Order;
use Modules\Order\Repositories\OrderRepository;

class OrderController extends CommonController
{
    /**
     * @var OrderRepository
     */
    private $orderRepository;

    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepository = $orderRepo;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('order::index');
    }

    /**
     * List order
     * @param Request $request
     * @return JsonResponse
     */
    public function filter(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'date_created';
        $direction = $request->direction ? $request->direction : 'desc';

        $orderBy = 'date_created';
        $direction = 'desc';

        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $orders = $this->orderRepository->filterOrders($filter, $orderBy, $direction, $paginate);
            $orders = $orders->toArray();

            if (isset($orders['links'])) {
                unset($orders['links']);
            }

            return $this->sendResponse($orders, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('order::msgs.label_order', 2)
            ]));
        } catch (QueryException $queryException) {
            return $this->sendError('Query Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_filter_column_not_exist')
            ]], 500);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('order::create');
    }

    /**
     * Create order
     * Store a newly created resource in storage.
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'customer_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();
            $order = $this->orderRepository->createEntity($input);

            return $this->sendResponse($order, __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('order::msgs.label_order', 1)
            ]), 201);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('order::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('order::edit');
    }

    /**
     * Update order
     * @param $id
     * @param OrderRequest $request
     * @return JsonResponse
     */
    public function update($id, OrderRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'customer_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $order = Order::query()->where('folio', $id)->first();

            if (empty($order)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('order::msgs.label_order', 1)
                    ])
                ]]);
            }

            $customer = Order::query()->where('folio', $id)
                ->where('customer_id', $input['customer_id'])
                ->first();

            if (empty($customer)) {
                return $this->sendError('Se debe crear una nueva orden para este cliente.', [], 400);
            }

            $order = $this->orderRepository->updateEntity($input, $id);

            return $this->sendResponse($order, __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('order::msgs.label_order', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $query = Order::query()->where('folio', $id);
            $order = $query->first();

            if (empty($order)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('order::msgs.label_order', 1)
                    ])
                ]]);
            }

            foreach ($query->get() as $row) {
                $inventory = Inventory::query()->find($row->inventories_id);

                if (empty($inventory)) {
                    return $this->sendError('Not Found', ['errors' => [
                        'not_found' => __('common::msgs.el_model_not_found', [
                            'model' => trans_choice('inventory::msgs.label_inventory', 1)
                        ])
                    ]]);
                }

                $inventory->quantity += $row->quantity;
                $inventory->sold -= $row->quantity;
                $inventory->save();
            }

            $movements = Movement::query()->where('orders_id', $order->id)->get();

            foreach ($movements as $movement) {
               $resultMovement = $this->destroyMovement($movement->id);
               if (!$resultMovement) {
                   return $this->sendError('Se ha detectado problema al eliminar la orden.', [], 422);
               }
            }

            $query->forceDelete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('order::msgs.label_order', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function allExportExcel(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'date_created';
        $direction = $request->direction ? $request->direction : 'desc';

        $orderBy = 'date_created';
        $direction = 'desc';

        $filter = $request->filter ? json_decode($request->filter) : [];

        try {
            $urlFile = $this->orderRepository->allExportExcel($filter, $orderBy, $direction, $paginate);

            return $this->sendResponse($urlFile, __('common::msgs.el_models_export_successfully', [
                'model' => trans_choice('order::msgs.label_order', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Get the 5 branches with the most ordered products
     */
    public function topBranchOffices(): JsonResponse
    {
        try {
            return $this->orderRepository->topBranchOffices();
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Get the 5 products with the most ordered products
     */
    public function topProducts(): JsonResponse
    {
        try {
            return $this->orderRepository->topProducts();
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Get totals
     */
    public function totals(): JsonResponse
    {
        try {
            return $this->orderRepository->totals();
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     * @return bool
     */
    public function destroyMovement($id): bool
    {
        try {
            $movement = Movement::query()->find($id);

            if (empty($movement)) {
                return false;
            }

            $motiveMovement = MotiveMovement::query()->find($movement->motive_movement_id);

            if (empty($motiveMovement)) {
                return false;
            }

            $inventory = Inventory::query()->find($movement->inventory_id);

            if (empty($inventory)) {
                return false;
            }

            switch ($motiveMovement->operation) {
                case 'SUM':
                    $inventory->quantity = $inventory->quantity - $movement->amount;
                    $inventory->save();
                    break;
                case 'SUBTRACTION':
                    $inventory->quantity = $inventory->quantity + $movement->amount;
                    $inventory->save();
                    break;
                case 'ADJUSTMENT':
                    $inventory->quantity = $movement->balance;
                    $inventory->save();
                    break;
            }

            $movement->delete();

            return true;
        } catch (Exception $exception) {
            return false;
        }
    }
}
