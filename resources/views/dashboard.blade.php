@extends('template.master')

@section('content')
    <div class="row">
        @php
            $colors = ['primary', 'secondary', 'danger', 'warning'];
        @endphp

        @foreach ($equipmentStats as $index => $stat)
            <div class="col-lg-3 mb-3">
                <div class="card bg-{{ $colors[$index % count($colors)] }}">
                    <div class="card-body">
                        <div class="card-text">
                            <h6 class="text-white">Total Unit {{ $stat->type_name }}</h6>
                            <h3 class="text-white">{{ $stat->total_equipment }}</h3>
                            <h6 class="text-white">Jumlah Unit {{ $stat->type_name }}.</h6>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="container">
        <!-- Tabs Sites -->
        <ul class="nav nav-tabs" id="siteTabs" role="tablist">
            @foreach ($sites as $site)
                <li class="nav-item">
                    <button class="nav-link @if ($loop->first) active @endif" data-bs-toggle="tab"
                        data-bs-target="#site-{{ Str::slug($site->id) }}">
                        {{ $site->name }}
                    </button>
                </li>
            @endforeach
            <li class="nav-item ms-auto">
                <form action="" method="get">
                    <input type="date" onchange="this.form.submit()" class="form-control" value="{{ request()->tanggal }}"
                        name="tanggal" id="">
                </form>
            </li>
        </ul>

        <!-- Content per Site -->
        <div class="tab-content mt-3">
            @foreach ($sites as $site)
                <div class="tab-pane fade @if ($loop->first) show active @endif" id="site-{{ Str::slug($site->id) }}">

                    @foreach ($site->shifts() as $shift)
                        <div class="card mb-3">
                            <div class="card-header">
                                Shift - {{ $shift->name }}
                            </div>
                            <div class="card-body d-flex gap-4 flex-wrap">
                                @foreach ($site->units as $item)
                                    @php
                                        $status = $groupedBySiteShift[$item->id . "_" . $shift->id]->status_checklist ?? "Belum Checklist";
                                        $map = [
                                            'Baik' => ['color' => 'text-primary', 'label' => 'Baik'],
                                            'Layak Pakai' => ['color' => 'text-success', 'label' => 'Layak Pakai'],
                                            'Rusak' => ['color' => 'text-danger', 'label' => 'Rusak'],
                                            'Tidak Tersedia' => ['color' => 'text-dark', 'label' => 'Tidak Tersedia'],
                                            'Belum Checklist' => ['color' => 'primary', 'label' => 'Belum Checklist'],
                                        ];
                                        $color = $map[$status]['color'];
                                        $label = $map[$status]['label'];
                                    @endphp

                                    <div class="text-center">
                                        <i class="bi bi-tractor {{ $color }}" style="font-size: 3rem;"></i>
                                        <div>{{ $item->unittype->name ?? 'Unknown' }}</div>
                                        <small>{{ $label }}</small>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('extraJS')
@endpush
