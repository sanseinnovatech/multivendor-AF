<!DOCTYPE html>
<html>

<head>
    <title>STBM Report</title>
    <link rel="stylesheet" href="{{ public_path('font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .section-title {
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .topic {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .participants {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
            border: 1px solid #000;
            padding: 10px;
            font-size: 14px;
            text-align: center;
        }

        .participant-item {
            border: 1px solid #000;
            padding: 6px;
            min-height: 30px;
        }

        .description {
            margin-top: 30px;
            font-size: 15px;
            line-height: 1.6;
        }

        .images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 30px;
        }

        .images img {
            width: 48%;
            height: auto;
            border: 1px solid #000;
            object-fit: cover;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <div>
            <h1>STBM Report {{ \Carbon\Carbon::parse($stbm->date)->format('F Y') }}</h1>
        </div>
        <div>
            <img src="{{ public_path('images/logo.jpg') }}" alt="logo" style="width:150px;">
        </div>
    </div>

    {{-- TOPIC --}}
    <div class="section-title">Topik</div>
    <div class="topic">{{ $stbm->topic }}</div>

    {{-- PESERTA --}}
    <div class="section-title">Nama Peserta</div>

    @php
        $chunks = $stbm->participant->chunk(20);
    @endphp

    @foreach ($chunks as $index => $group)
        <div class="{{ $index > 0 ? 'page-break' : '' }}">
            <div class="participants">
                @for ($i = 0; $i < 20; $i++)
                    @php $peserta = $group[$i] ?? null; @endphp
                    <div class="participant-item">
                        {{ $i + 1 + ($index * 20) }}.
                        {{ $peserta ? $peserta->name : '' }}
                    </div>
                @endfor
            </div>
        </div>
    @endforeach

    {{-- DESKRIPSI --}}
    <div class="section-title">Deskripsi</div>
    <div class="description">
        {{ $stbm->description }}
    </div>

    {{-- GAMBAR --}}
    <div class="section-title">Dokumentasi</div>
    <div class="images">
        @forelse ($stbm->images as $img)
            <img src="{{ public_path('storage/' . $img->image) }}" alt="gambar">
        @empty
            <p>Tidak ada gambar</p>
        @endforelse
    </div>

</body>

</html>
