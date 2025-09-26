<?php

namespace Modules\Order\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Common\Models\BranchOffice;
use Modules\Configuration\Models\Configuration;
use Modules\Customer\Models\Customer;
use Modules\Order\Models\Order;
use Modules\Order\Repositories\OrderRepository;

class PdfOrderController extends CommonController
{
    /**
     * @var OrderRepository
     */
    private $repository;

    public function __construct(OrderRepository $repository)
    {
        $this->repository = $repository;
    }

    public function generateOrderPdf(Request $request)
    {
        try {
            $orderId = $request->query('orderId');
            $name = $request->query('name');

            $order = Order::query()->where('folio', $orderId)->first();

            if (empty($order)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('order::msgs.label_order', 1)
                    ])
                ]]);
            }

            $result = $this->repository->pdfOrder($order->folio);
            $customer = Customer::query()->find($order->customer_id);
            $customer_address = '';

            if (!empty($customer)) {
                $customer_address = $customer->inline_address;
            }

            $branchOffice = BranchOffice::query()->find($order->branch_offices_id);
            $branch_office_address = '';

            if (!empty($branchOffice)) {
                $branch_office_address = $branchOffice->inline_address;
            }

            $config = Configuration::query()->first();
            $company_address = '';

            if (!empty($config)) {
                $company_address = $config->inline_address;
            }

            $dateCreated = new Carbon($result[0]->date_created);

            $data = [
                'date' => $dateCreated->format('d/m/Y'),
                'orderNumber' => $order->folio,
                'clientName' => $result[0]->customer_name,
                'clientAddress' => $customer_address,
                'clientEmail' => $result[0]->customer_email,
                'clientCellPhone' => $result[0]->customer_cellphone,
                'clientPhone' => $result[0]->customer_phone,
                'items' => $result,
                'quantity' => $result[0]->total_quantity,
                'total' => $result[0]->total_revenues,
                'observation' => $result[0]->observation,
                'company_name' => $config->trade_name,
                'email' => $config->email,
                'cellphone' => $config->cellphone,
                'address' => $company_address,
                'branchOfficeName' => $result[0]->branch_office_name,
                'branchOfficeAddress' => $branch_office_address,
                'branchOfficeEmail' => $result[0]->branch_office_email,
                'branchOfficeCellPhone' => $result[0]->branch_office_whatsapp,
                'branchOfficePhone' => $result[0]->branch_office_phone,
            ];

            $pdf = PDF::loadView('order::pdf.order', $data);

            return $pdf->download($name);

        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
