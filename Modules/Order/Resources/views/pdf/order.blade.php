<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            color: #00b051;
            margin-top: 50px;
        }

        .section {
            margin-bottom: 15px;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .section-margin {
            margin-top: 5px;
        }

        .total {
            font-weight: bold;
            text-align: right;
        }

        table thead th {
            background-color: #00b051; /* Verde corporativo */
            color: white; /* Texto blanco */
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }

        .signatures-container {
            margin-top: 60px;
        }

        .signature-column {
            width: 100%;
        }

        .signature-line {
            margin-top: 40px;
            border-top: 1px solid black;
            width: 100%;
        }

        .company-name {
            text-align: center;
        }

        .table-header {
            width: 100%;
            border-collapse: collapse; /* Elimina espacios entre celdas */
        }

        .table-header td {
            vertical-align: center;
            padding: 5px 10px; /* Espaciado interno */
            border: 1px solid transparent;
        }

        .name {
            font-weight: bold;
            font-size: 16px;
        }

        p {
            margin: 5px 0; /* Espaciado entre líneas */
        }

        .line {
            margin-top: 0;
            margin-bottom: 10px;
            border-top: 1px solid #00b051;
            width: 100%;
        }
    </style>
    <title></title>
</head>
<body>

<table class="table-header">
    <tr>
        <td>
            <img src="{{ public_path("images/logo.png") }}" alt="" style="width: 150px; height: 150px;">
        </td>

        <td>
            <p class="name">{{ $company_name}}</p>
            <p>{{ $email }}</p>
            <p>{{ $cellphone }}</p>
            <p>{{ $address }}</p>
        </td>

        <td>
            <div class="title">REMISIÓN DE ENTREGA</div>
        </td>
    </tr>
</table>

<div class="line"></div>

<!-- Fecha y Número -->
<div>
    <strong>Fecha</strong><br>
    {{ $date }}
</div>

<div class="section-margin">
    <strong>Folio</strong><br>
    [{{ $orderNumber }}]
</div>

<!-- Client -->
<div class="section">
    <strong>Cliente</strong><br>
    <span>Nombre: </span>{{ $clientName }}<br>
    <span>Correo electrónico: </span>{{ $clientEmail }}<br>
    <span>Dirección: </span>{{ $clientAddress }}<br>
    <span>Celular: </span>{{ $clientCellPhone }}<br>
    <span>Teléfono: </span>{{ $clientPhone }}<br>
</div>

<div class="section-margin">
    <strong>Sucursal</strong><br>
    <span>Nombre: </span>{{ $branchOfficeName }}<br>
    <span>Correo electrónico: </span>{{ $branchOfficeEmail }}<br>
    <span>Dirección: </span>{{ $branchOfficeAddress }}<br>
    <span>Celular: </span>{{ $branchOfficeCellPhone }}<br>
    <span>Teléfono: </span>{{ $branchOfficePhone }}<br>
</div>

<!-- Tabla de productos -->
<table class="section-margin">
    <thead>
    <tr>
        <th>Folio</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Cantidad (PZ)</th>
        <th>Precio</th>
        <th>Totales</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $item['product_number'] }}</td>
            <td>{{ $item['product_name'] }}</td>
            <td>{{ $item['product_description'] }}</td>
            <td>{{ $item['quantity'] }}</td>
            <td>${{ number_format($item['sale_price'], 2) }}</td>
            <td>${{ number_format($item['revenues'], 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<!-- Totales -->
<div class="total">
    CANTIDAD: {{ number_format($quantity, 2) }}<br>
    <strong>TOTAL: ${{ number_format($total, 2) }}</strong>
</div>

<div class="signatures-container">
    <table>
        <tr>
            <td>
                <div class="signature-column">
                    <div class="company-name">
                        Autorizado por
                    </div>
                    <div class="signature-line"></div>
                </div>
            </td>

            <td>
                <div class="signature-column">
                    <div class="company-name">
                        Cliente
                    </div>
                    <div class="signature-line"></div>
                </div>
            </td>
        </tr>
    </table>
</div>

<!-- Instrucciones -->
<div class="section">
    <strong>Observación</strong><br>
    {{ $observation }}
</div>
</body>
</html>
