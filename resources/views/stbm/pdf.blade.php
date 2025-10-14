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
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid black;
            text-align: left;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
        }

        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: none;
        }

        .header h1 {
            margin: 0;
            padding: 0;
        }

        .img-table td {
            border: none;
            text-align: center;
            padding: 5px;
        }

        .img-table img {
            width: 220px;
            height: 150px;
            object-fit: cover;
            border: 1px solid #ddd;
            margin: 5px;
        }

        .no-border {
            border: none !important;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <table class="no-border">
        <tr class="no-border">
            <td class="no-border" style="width:70%">
                <h1><b>STBM Report {{ \Carbon\Carbon::parse($stbm->date)->format('F Y') }}</b></h1>
                <div>STBM Report {{ \Carbon\Carbon::parse($stbm->date)->format('F Y') }}</div>
            </td>
            <td class="no-border" style="text-align:right;">
                <img src="{{ public_path('images/logo.jpg') }}" style="width:150px;" alt="logo">
            </td>
        </tr>
    </table>

    {{-- DETAIL --}}
    <table>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Lokasi</th>
            <th>Topic</th>
            <th>Keterangan</th>
            <th>Tanggal</th>
        </tr>
        <tr>
            <td>1</td>
            <td>{{ $stbm->user->name }}</td>
            <td>{{ $stbm->location->name }}</td>
            <td>{{ $stbm->topic }}</td>
            <td>{{ $stbm->description }}</td>
            <td>{{ Helpers::formatDate($stbm->date) }} {{ \Carbon\Carbon::parse($stbm->date)->format('H:i') }}</td>
        </tr>
    </table>

    {{-- PESERTA --}}
    @php
        $chunks = $stbm->participant->chunk(20);
    @endphp

    @foreach ($chunks as $index => $group)
        <div class="{{ $index > 0 ? 'page-break' : '' }}">
            <br>
            <table>
                <tr>
                    <th style="width:40px;">No</th>
                    <th>Peserta</th>
                </tr>

                @for ($i = 0; $i < 20; $i++)
                    @php $peserta = $group[$i] ?? null; @endphp
                    <tr>
                        <td>{{ $i + 1 + ($index * 20) }}</td>
                        <td>{{ $peserta ? $peserta->name : '' }}</td>
                    </tr>
                @endfor
            </table>
        </div>
    @endforeach

    {{-- GAMBAR --}}
    <br>
    <table class="img-table">
        <tr>
            <th colspan="2">Gambar</th>
        </tr>

        @if ($stbm->images->isEmpty())
            <tr>
                <td colspan="2">Tidak ada gambar</td>
            </tr>
        @else
            @foreach ($stbm->images->chunk(2) as $imgRow)
                <tr>
                    @foreach ($imgRow as $img)
                        <td>
                            <img src="{{ public_path('storage/' . $img->image) }}" alt="gambar">
                        </td>
                    @endforeach
                    @if ($imgRow->count() < 2)
                        <td></td>
                    @endif
                </tr>
            @endforeach
        @endif
    </table>

</body>
</html>
