@extends('template.master')

@section('content')
    {{-- <div class="row">
        <div class="col-lg-3">
            <div class="card bg-primary">
                <div class="card-body">
                    <div class="card-text">
                        <h6 class="text-white">Data Sparepart (Jumlah)</h6>
                        <h3 class="text-white" id="sparepart">{{ $countSparepart }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card bg-secondary">
                <div class="card-body">
                    <div class="card-text">
                        <h6 class="text-white">Data Lokasi Sparepart (Jumlah)</h6>
                        <h3 class="text-white" id="location">{{ $countLokasi }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card bg-danger">
                <div class="card-body">
                    <div class="card-text">
                        <h6 class="text-white">Data Rak Sparepart (Jumlah)</h6>
                        <h3 class="text-white" id="rack">{{ $countRak }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card bg-success">
                <div class="card-body">
                    <div class="card-text">
                        <h6 class="text-white">Data Supplier (Jumlah)</h6>
                        <h3 class="text-white" id="supplier">{{ $countSupplier }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                        <div class="mb-3 mb-sm-0">
                            <h5 class="card-title fw-semibold">Arus Kas</h5>
                        </div>
                    </div>
                    <div id="chart"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Yearly Breakup -->
                    <div class="overflow-hidden card">
                        <div class="p-4 card-body">
                            <h5 class="card-title mb-9 fw-semibold">Pemasukan Bulanan</h5>
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h4 class="mb-3 fw-semibold">Rp 1.250.000.000</h4>
                                    <div class="mb-3 d-flex align-items-center">
                                        <span
                                            class="me-1 rounded-circle bg-light-success round-20 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-arrow-up-left text-success"></i>
                                        </span>
                                        <p class="mb-0 text-dark me-1 fs-3">+9%</p>
                                        <p class="mb-0 fs-3">bulan ini</p>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="me-4">
                                            <span class="round-8 bg-primary rounded-circle me-2 d-inline-block"></span>
                                            <span class="fs-2">Juli 2025</span>
                                        </div>
                                        <div>
                                            <span
                                                class="round-8 bg-light-primary rounded-circle me-2 d-inline-block"></span>
                                            <span class="fs-2">Juni 2025</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="d-flex justify-content-center">
                                        <div id="breakup"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <!-- Monthly Earnings -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row alig n-items-start">
                                <div class="col-8">
                                    <h5 class="card-title mb-9 fw-semibold">Pengeluaran Bulanan</h5>
                                    <h4 class="mb-3 fw-semibold">Rp 175.500.000</h4>
                                    <div class="pb-1 d-flex align-items-center">
                                        <span
                                            class="me-2 rounded-circle bg-light-danger round-20 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-arrow-down-right text-danger"></i>
                                        </span>
                                        <p class="mb-0 text-dark me-1 fs-3">-5%</p>
                                        <p class="mb-0 fs-3">bulan ini</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="d-flex justify-content-end">
                                        <div
                                            class="p-6 text-white bg-danger rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="ti ti-currency-dollar fs-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="earning"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="p-4 card-body">
                    <div class="mb-4">
                        <h5 class="card-title fw-semibold">Aktivitas Terakhir</h5>
                    </div>
                    <ul class="mb-0 timeline-widget position-relative mb-n5">
                        <li class="overflow-hidden timeline-item d-flex position-relative">
                            <div class="flex-shrink-0 timeline-time text-dark text-end">09:30</div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="flex-shrink-0 my-8 border border-2 timeline-badge border-primary"></span>
                                <span class="flex-shrink-0 timeline-badge-border d-block"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1">Pembelian Komputer Muhammad Afif</div>
                        </li>
                        <li class="overflow-hidden timeline-item d-flex position-relative">
                            <div class="flex-shrink-0 timeline-time text-dark text-end">10:00 am</div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="flex-shrink-0 my-8 border border-2 timeline-badge border-info"></span>
                                <span class="flex-shrink-0 timeline-badge-border d-block"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1 fw-semibold">Pembelian Sparepart DT-13<a
                                    href="javascript:void(0)" class="text-primary d-block fw-normal">#ML-3467</a>
                            </div>
                        </li>
                        <li class="overflow-hidden timeline-item d-flex position-relative">
                            <div class="flex-shrink-0 timeline-time text-dark text-end">12:00 am</div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="flex-shrink-0 my-8 border border-2 timeline-badge border-success"></span>
                                <span class="flex-shrink-0 timeline-badge-border d-block"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1">Pembayaran Rp 5.000.000 ke Supplier</div>
                        </li>
                        <li class="overflow-hidden timeline-item d-flex position-relative">
                            <div class="flex-shrink-0 timeline-time text-dark text-end">09:30 am</div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="flex-shrink-0 my-8 border border-2 timeline-badge border-warning"></span>
                                <span class="flex-shrink-0 timeline-badge-border d-block"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1 fw-semibold">Pembelian Sparepart L-01 <a
                                    href="javascript:void(0)" class="text-primary d-block fw-normal">#ML-3467</a>
                            </div>
                        </li>
                        <li class="overflow-hidden timeline-item d-flex position-relative">
                            <div class="flex-shrink-0 timeline-time text-dark text-end">09:30 am</div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="flex-shrink-0 my-8 border border-2 timeline-badge border-danger"></span>
                                <span class="flex-shrink-0 timeline-badge-border d-block"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1 fw-semibold">Update Data unit
                            </div>
                        </li>
                        <li class="overflow-hidden timeline-item d-flex position-relative">
                            <div class="flex-shrink-0 timeline-time text-dark text-end">12:00 am</div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="flex-shrink-0 my-8 border border-2 timeline-badge border-success"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1">Pembayaran Server</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-8 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="p-4 card-body">
                    <h5 class="mb-4 card-title fw-semibold">Pekerjaan Terakhir</h5>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle text-nowrap">
                            <thead class="text-dark fs-4">
                                <tr>
                                    <th class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">Id</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">Nama</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">Jenis Pekerjaan</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">Level</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">Anggaran</h6>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">1</h6>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-1 fw-semibold">Muhammad Afif</h6>
                                        <span class="fw-normal">Web Designer</span>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal">Perbaikan tampilan website</p>
                                    </td>
                                    <td class="border-bottom-0">
                                        <div class="gap-2 d-flex align-items-center">
                                            <span class="badge bg-primary rounded-3 fw-semibold">Low</span>
                                        </div>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold fs-4">Rp 1.500.000</h6>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">2</h6>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-1 fw-semibold">Yanuar Antama Saiya</h6>
                                        <span class="fw-normal">Database Analis</span>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal">Merapikan Database</p>
                                    </td>
                                    <td class="border-bottom-0">
                                        <div class="gap-2 d-flex align-items-center">
                                            <span class="badge bg-secondary rounded-3 fw-semibold">Medium</span>
                                        </div>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold fs-4">Rp 1.500.000</h6>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">3</h6>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-1 fw-semibold">Muhammad Nor Kholit</h6>
                                        <span class="fw-normal">web developer</span>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal">Membuat Backend Website</p>
                                    </td>
                                    <td class="border-bottom-0">
                                        <div class="gap-2 d-flex align-items-center">
                                            <span class="badge bg-danger rounded-3 fw-semibold">High</span>
                                        </div>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold fs-4">Rp 1.000.000</h6>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold">4</h6>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-1 fw-semibold">Okan</h6>
                                        <span class="fw-normal">Website Developer</span>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal">Membuat Frontend website</p>
                                    </td>
                                    <td class="border-bottom-0">
                                        <div class="gap-2 d-flex align-items-center">
                                            <span class="badge bg-success rounded-3 fw-semibold">Critical</span>
                                        </div>
                                    </td>
                                    <td class="border-bottom-0">
                                        <h6 class="mb-0 fw-semibold fs-4">Rp 1.000.000</h6>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

{{-- @push('extraJS')
<script>
    $(document).ready(function () {
        const arusKasData = @json($arus_kas_chart);
        const categories = arusKasData.map(item => item.location_name);
        const pemasukan = arusKasData.map(item => parseFloat(item.pemasukan));
        const pengeluaran = arusKasData.map(item => parseFloat(item.pengeluaran));

        var chart = {
            series: [{
                name: "Pemasukan",
                data: pemasukan
            },
            {
                name: "Pengeluaran",
                data: pengeluaran
            },
            ],

            chart: {
                type: "bar",
                height: 345,
                offsetX: -15,
                toolbar: {
                    show: true
                },
                foreColor: "#adb0bb",
                fontFamily: "inherit",
            },

            colors: ["#5D87FF", "#49BEFF"],

            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: "35%",
                    borderRadius: [6],
                    borderRadiusApplication: "end",
                    borderRadiusWhenStacked: "all",
                },
            },

            dataLabels: {
                enabled: false
            },
            legend: {
                show: true
            },

            grid: {
                borderColor: "rgba(0,0,0,0.1)",
                strokeDashArray: 3,
            },

            xaxis: {
                categories: categories,
                labels: {
                    style: {
                        cssClass: "grey--text lighten-2--text fill-color"
                    },
                },
            },

            yaxis: {
                min: 0,
                tickAmount: 4,
                labels: {
                    style: {
                        cssClass: "grey--text lighten-2--text fill-color"
                    },
                    formatter: function (val) {
                        return val.toLocaleString("id-ID"); // 👉 Format ribuan
                    }
                },
            },

            tooltip: {
                theme: "light",
                y: {
                    formatter: function (val) {
                        return val.toLocaleString("id-ID"); // 👉 Tooltip diformat juga
                    }
                }
            },

            responsive: [{
                breakpoint: 600,
                options: {
                    plotOptions: {
                        bar: {
                            borderRadius: 3
                        }
                    },
                },
            }],
        };


        var chart = new ApexCharts(document.querySelector("#chart"), chart);
        chart.render();
    })
</script>
@endpush --}}
