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
                        STBM Report {{ \Carbon\Carbon::createFromFormat('m', date("m"))->format('F') }}
                        {{ date("Y") }}
                    </div>
                </td>
                <td width="100%" style="text-align: right;border: none;">
                    <img style="width: 150px;" src="{{ public_path('images/logo.jpg') }}" alt="logo">
                </td>
            </tr>
            {{-- <tr>
                <td>
                    <div style="padding-top: 25px;" class="table">
                        <table style="border-collapse: collapse;" class="table">
                            <tbody class="text-left">
                                <tr class="text-left">
                                    <td class="text-left"><b>STBM Report # :
                                            {{ \Carbon\Carbon::createFromFormat('m', date("m"))->format('F') }}
                                            {{ date("Y") }}</b></td>
                                </tr>
                                <tr>
                                    <td class="text-left">Unit Name : - -</td>
                                </tr>
                                <tr>
                                    <td class="text-left">Unit # : -</td>
                                </tr>
                                <tr>
                                    <td class="text-left">Pdf di buat pada # : {{ date('Y-m-d H:i:s') }} </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr> --}}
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
            @foreach ($stbm as $st)
                <tr>
                    <td style="vertical-align: top;">{{ $loop->iteration }}</td>
                    <td style="vertical-align: top;">{{ $st->user()->name }}</td>
                    <td style="vertical-align: top;">{{ $st->location->name }}</td>
                    <td style="vertical-align: top;">{{ $st->topic }}</td>
                    <td style="vertical-align: top;">{{ $st->description }}</td>

                    {{-- <td style="vertical-align: top;">
                        <ul>
                            @foreach ($st->images as $img)
                            <li>{{ $img->image }}</li>
                            @endforeach
                        </ul>
                    </td> --}}
                    <td style="vertical-align: top;">{{ Helpers::formatDate(date: $st->date) }} </td>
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
            <th>Peserta</th>
        </tr>

        @if (empty($stbm))
            <tr>
                <td colspan="{{ \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth + 2 }}">Data Laporan Kosong
                </td>
            </tr>
        @else
            @foreach ($stbm as $st)
                <tr>
                    <td style="vertical-align: top;width:40px">{{ $loop->iteration }}</td>
                    <td style="vertical-align: top;">
                        <ul>
                            @foreach ($st->participant as $participant)
                                <li>{{ $participant->name }}</li>
                            @endforeach
                        </ul>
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
            @foreach ($stbm as $st)
                <tr>
                    <td style="vertical-align: top;width:40px">{{ $loop->iteration }}</td>

                    <td style="vertical-align: top;">
                        <div style="white-space: normal;">
                            @foreach ($st->images as $img)
                                <img src="{{ public_path('storage/' . $img->image) }}" style="
                                                                        display: inline-block;
                                                                        width: 100px;
                                                                        height: auto;
                                                                        max-height: 100px;
                                                                        margin: 3px;
                                                                        object-fit: contain;
                                                                        border: 1px solid #ddd;
                                                                        vertical-align: top;
                                                                    " alt="">
                            @endforeach
                        </div>
                    </td>


                </tr>
            @endforeach
        @endif
    </table>

    {{-- <table class="text-center" style="padding-top:20px; border: 1px solid #000; width: 20%">
        <tr style="border: 1px solid #000">
            <td colspan="3" style="border: 1px solid #000;font-size:13px; background-color: #b6b6b6;">Catatan</td>
        </tr>
        <tr>
            <td colspan="1" style="border: 1px solid #000;font-size:13px;text-align:center !important">
                <i class="fa fa-check-circle-o text-success" aria-hidden="true" style="color:green;font-size: 20px"></i>

            </td>
            <td colspan="2" style="text-align:center !important;border: 1px solid #000;font-size:13px;">Baik</td>
        </tr>
        <tr>
            <td colspan="1" style="border: 1px solid #000;font-size:13px;text-align:center !important">
                <i class="fa fa-times-circle-o text-danger" aria-hidden="true" style="color:red;font-size: 20px"></i>

            </td>
            <td colspan="2" style="text-align:center !important;border: 1px solid #000;font-size:13px;">Rusak</td>
        </tr>
        <tr>
            <td colspan="1" style="border: 1px solid #000;font-size:13px;text-align:center !important">
                <i class="fa fa-times-circle-o text-warning" aria-hidden="true"
                    style="color:#FFDE21;font-size: 20px"></i>

            </td>
            <td colspan="2" style="text-align:center !important;border: 1px solid #000;font-size:13px;">layak Pakai
            </td>
        </tr>
        <tr>
            <td colspan="1" style="border: 1px solid #000;font-size:13px;text-align:center !important">
                -
            </td>
            <td colspan="2" style="text-align:center !important;border: 1px solid #000;font-size:13px;">NA (Not
                Applicable)</td>
        </tr>
        <tr>
            <td colspan="1" style="border: 1px solid #000;font-size:13px;text-align:center !important">
                -
            </td>
            <td colspan="2" style="text-align:center !important;border: 1px solid #000;font-size:13px;">NI (Not
                Isnpected)</td>
        </tr>
    </table> --}}


</body>

</html>
