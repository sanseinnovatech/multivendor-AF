<!DOCTYPE html>
<html>

<head>
    <title>STBM Report</title>
    <link rel="stylesheet" href="{{ public_path('font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .table {
            table-layout: fixed;
            width: 100%;
        }

        .table td,
        .table th {
            word-wrap: break-word;
            overflow-wrap: break-word;
            padding: 5px;
            border: 1px solid #000;
        }

        /* table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    } */

        th,
        td {
            border: 1px solid black;
            text-align: start;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-left: 50%;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
        }

        .notes {
            text-align: right;
        }
    </style>
</head>

<body>
    <table style="width: 100%; border-collapse: collapse;" class="table">
        <tbody>
            <tr>
                <td width="100%" class="text-left" style="padding-left:0px;border: none;">
                    <h1 style="margin: 0; padding-top: 8px;"><b>STBM Report
                            {{ \Carbon\Carbon::createFromFormat('m', date("m"))->format('F') }}
                            {{ date("Y") }}</b></h1>
                    <div>
                        STBM Report {{ \Carbon\Carbon::parse($stbm->date)->format('F Y') }}
                    </div>

                </td>
                <td width="100%" style="text-align: right;border: none;">
                    <img style="width: 150px;" src="{{ public_path('images/logo.jpg') }}" alt="logo">
                </td>
            </tr>
        </tbody>
    </table>
    <br />
    <br />
    <br />
    <table>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Lokasi</th>
            <th>Topic</th>
            <th>Keterangan</th>
            {{-- <th>Gambar</th> --}}
            <th>Tanggal</th>

        </tr>

        @if (empty($stbm))
            <tr>
                <td colspan="{{ \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth + 2 }}">Data Laporan Kosong
                </td>
            </tr>
        @else
            <tr>
                <td style="vertical-align: top;">1</td>
                <td style="vertical-align: top;">{{ $stbm->user->name }}</td>
                <td style="vertical-align: top;">{{ $stbm->location->name }}</td>
                <td style="vertical-align: top;">{{ $stbm->topic }}</td>
                <td style="vertical-align: top;">{{ $stbm->description }}</td>
                <td style="vertical-align: top;">
                    {{ Helpers::formatDate(date: $stbm->date) }} {{ \Carbon\Carbon::parse($stbm->date)->format('H:i') }}
                </td>
            </tr>
        @endif
    </table>
    <br>
    <br>
    <br>
    <table>
        <tr>
            <th>No</th>
            <th>Peserta</th>
        </tr>

        @if (empty($stbm))
            <tr>
                <td colspan="{{ \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth + 2 }}">Data Laporan Kosong
                </td>
            </tr>
        @else
            @foreach ($stbm->participant as $st)
                <tr>
                    <td style="vertical-align: top;width:40px">{{ $loop->iteration }}</td>
                    <td style="vertical-align: top;">
                        {{$st->name}}
                    </td>
                </tr>
            @endforeach
        @endif
    </table>
    <br>
    <br>
    <br>
    <table>
        <tr>
            <th>No</th>
            <th>Gambar</th>
        </tr>

        @if (empty($stbm))
            <tr>
                <td colspan="{{ \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth + 2 }}">Data Laporan Kosong
                </td>
            </tr>
        @else
            @foreach ($stbm->images as $img)
                <tr>
                    <td style="vertical-align: top;width:40px">{{ $loop->iteration }}</td>

                    <td style="vertical-align: top;">
                        <img src="{{ public_path("storage/" . $img->image) }}"
                            style="display: inline-block;width: 100px;height: auto;max-height: 100px;margin: 3px;object-fit: contain;border: 1px solid #ddd;vertical-align: top;"
                            alt="">
                    </td>


                </tr>
            @endforeach
        @endif
    </table>


</body>

</html>
