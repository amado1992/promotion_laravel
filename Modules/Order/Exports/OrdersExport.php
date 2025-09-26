<?php

namespace Modules\Order\Exports;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeExport;
use Modules\Configuration\Models\Configuration;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

/**
 * Class OrdersExport
 * @package Modules\Order\Exports
 */
class OrdersExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
{
    use Exportable;

    protected $query;
    protected $start;
    protected $row;
    protected $totals;

    public function __construct($query)
    {
        $this->query = $query;
        $this->start = 1;
        $this->row = $this->start;
        $this->totals = [
            'quantity' => 0,
            'sale_price' => 0,
            'revenues' => 0,
        ];
    }

    public function query()
    {
        return $this->query;
    }

    public function map($order): array
    {
        $this->row++;

        $this->totals['quantity'] += $order->quantity;
        $this->totals['sale_price'] += $order->sale_price;
        $this->totals['revenues'] += $order->revenues;

        $client = !empty($order->customer) ? $order->customer->reason_social : "";
        $branchOffices = !empty($order->branchOffices) ? $order->branchOffices->name : "";

        $product = !empty($order->inventory) ? ($order->inventory->product ?? null) : null;
        $product_name = "";
        $product_material = "";

        if (!empty($product)) {
            $product_name = $product->name;
            $product_material = $product->material_description;
        }

        $date = (new Carbon($order->date_created))->format('d-m-Y');

        return [
            $order->folio,
            $client,
            $product_name,
            $product_material,
            $branchOffices,
            $date,
            $order->quantity,
            $order->observation
        ];
    }

    public function headings(): array
    {
        return [
            'ORDEN',
            'ClIENTE',
            'NOMBRE',
            'MATERIAL',
            'SUCURSAL',
            'FECHA DE CREACIÓN',
            'CANTIDAD',
            'OBSERVACIÓN'
        ];
    }

    public function startCell(): string
    {
        return "A$this->start";
    }

    public function columnFormats(): array
    {
        return [];
    }

    public function drawings()
    {
        $configuration = Configuration::find(1);

        if ($configuration->file) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(Storage::disk('public')->path($configuration->file->url));
            $drawing->setHeight(72);
            $drawing->setCoordinates('C1');
            return $drawing;
        } else
            return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->getStyle("A$this->start:H$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('FFFFFF'); // Letra blanca

                $sheet->getStyle("A$this->start:H$this->start")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('073763'); // Fondo azul

                $sheet->getStyle("A$this->start:H$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:H$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:H$this->row")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $this->row += 1;
                $sheet->getStyle("G$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("G$this->row");
                $sheet->getStyle("G$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("G$this->row", $this->totals['quantity']);
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Promospc');
                $eventProperties->setTitle('Ordenes');
            }
        ];
    }
}
