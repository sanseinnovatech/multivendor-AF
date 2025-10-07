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
            @foreach ($groupedBySiteShift as $site => $shifts)
                <li class="nav-item">
                    <button class="nav-link @if ($loop->first) active @endif" data-bs-toggle="tab"
                        data-bs-target="#site-{{ Str::slug($site) }}">
                        {{ $site }}
                    </button>
                </li>
            @endforeach
        </ul>

        <!-- Content per Site -->
        <div class="tab-content mt-3">
            @foreach ($groupedBySiteShift as $site => $shifts)
                <div class="tab-pane fade @if ($loop->first) show active @endif"
                    id="site-{{ Str::slug($site) }}">

                    @foreach ($shifts as $shiftName => $unit)
                        <div class="card mb-3">
                            <div class="card-header">
                                Shift - {{ $shiftName }}
                            </div>
                            <div class="card-body d-flex gap-4 flex-wrap">
                                @foreach ($unit as $item)
                                    @php
                                        $status = $item->status_checklist;
                                        $map = [
                                            'Baik' => ['color' => 'text-primary', 'label' => 'Baik'],
                                            'Layak Pakai' => ['color' => 'text-success', 'label' => 'Layak Pakai'],
                                            'Rusak' => ['color' => 'text-danger', 'label' => 'Rusak'],
                                            'Tidak Tersedia' => ['color' => 'text-dark', 'label' => 'Tidak Tersedia'],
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
