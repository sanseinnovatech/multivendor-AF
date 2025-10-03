<!DOCTYPE html>
<html>
<head>
    <title>Daily Report - {{ $daily->code_report }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table td, .table th {
            border: 1px solid #000;
            padding: 6px;
        }
    </style>
</head>
<body>
    <h1>Daily Report</h1>

    <table class="table">
        <tr>
            <th>Kode Report</th>
            <td>{{ $daily->code_report }}</td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td>{{ $daily->date }}</td>
        </tr>
        <tr>
            <th>Lokasi</th>
            <td>{{ $location->name }}</td>
        </tr>
        <tr>
            <th>Unit</th>
            <td>{{ $unit->unit_code }}</td>
        </tr>
        <tr>
            <th>Dibuat oleh</th>
            <td>{{ $user->name }}</td>
        </tr>
    </table>
</body>
</html>
