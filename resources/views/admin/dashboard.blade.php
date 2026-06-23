{{-- Inlcude layout utama (Sidebar dan footer) --}}
@extends('layouts.app')

{{-- Set title berdasarkan page --}}
@section('title', 'Admin Dashboard')

{{-- Untuk menggunakan css --}}
@push('styles')
<style>
    /* Custom icon container agar presisi di tengah */
    .custom-icon-box {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 0.5rem;
        flex-shrink: 0;
    }
    
    /* Memaksa icon reset margin & padding bawaan font-icon */
    .custom-icon-box i {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.75rem !important;
        line-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Warna Background Custom */
    .bg-pastel-blue { background-color: #55c6e8; }
    .bg-pastel-green { background-color: #5ddab4; }
    .bg-pastel-red { background-color: #ff7976; }
    .bg-pastel-purple { background-color: #9694ff; }
    .bg-pastel-cyan { background-color: #20c997; }
</style>
@endpush

{{-- Isi content --}}
@section('content')

    <div class="page-heading">
        <div class="page-title">
            <div class="row mb-4">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard Admin</h3>
                    <p class="text-subtitle text-muted">Monitoring produksi wax injection</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first d-flex justify-content-end align-items-center">
                    <span class="text-muted">
                        <i class="bi bi-calendar"></i> Selasa, 23 Juni 2026
                    </span>
                </div>
            </div>
        </div>

        <section class="section">
            <!-- Summary Cards -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-3 mb-4">
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-extrabold mb-1">1.640</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Total Produksi Hari Ini</span>
                            </div>
                            <div class="custom-icon-box bg-pastel-blue">
                                <i class="bi bi-box-seam text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-extrabold mb-1">2.000</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Target Produksi</span>
                            </div>
                            <div class="custom-icon-box bg-pastel-green">
                                <i class="bi bi-bullseye text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-extrabold mb-1">1.7%</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Tingkat Defect</span>
                            </div>
                            <div class="custom-icon-box bg-pastel-red">
                                <i class="bi bi-exclamation-triangle text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-extrabold mb-1">75%</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Utilisasi Mesin</span>
                            </div>
                            <div class="custom-icon-box bg-pastel-purple">
                                <i class="bi bi-speedometer2 text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-extrabold mb-1">4</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Operator Aktif</span>
                            </div>
                            <div class="custom-icon-box bg-pastel-cyan">
                                <i class="bi bi-person-fill text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header text-start">
                            <h4>Produksi Mingguan</h4>
                        </div>
                        <div class="card-body">
                            <div id="chart-produksi"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Panels -->
            <div class="row">
                <!-- Status Mesin -->
                <div class="col-12 col-xl-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header border-bottom text-start">
                            <h4 class="card-title">Status Mesin</h4>
                        </div>
                        <div class="card-body p-0 text-start">
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless mb-0">
                                    <thead class="text-muted">
                                        <tr>
                                            <th class="ps-4">Mesin</th>
                                            <th>Status</th>
                                            <th>Suhu (°C)</th>
                                            <th>Tekanan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 01</td>
                                            <td><span class="badge bg-light-success text-success">Aktif</span></td>
                                            <td>72</td>
                                            <td>85</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 02</td>
                                            <td><span class="badge bg-light-success text-success">Aktif</span></td>
                                            <td>70</td>
                                            <td>82</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 03</td>
                                            <td><span class="badge bg-light-warning text-warning">Maintenance</span></td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 04</td>
                                            <td><span class="badge bg-light-success text-success">Aktif</span></td>
                                            <td>74</td>
                                            <td>88</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 05</td>
                                            <td><span class="badge bg-light-secondary text-secondary">Idle</span></td>
                                            <td>65</td>
                                            <td>70</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 06</td>
                                            <td><span class="badge bg-light-success text-success">Aktif</span></td>
                                            <td>71</td>
                                            <td>84</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 07</td>
                                            <td><span class="badge bg-light-success text-success">Aktif</span></td>
                                            <td>73</td>
                                            <td>86</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 font-bold">Mesin Injeksi 08</td>
                                            <td><span class="badge bg-light-success text-success">Aktif</span></td>
                                            <td>75</td>
                                            <td>90</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Produksi Terbaru -->
                <div class="col-12 col-xl-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header border-bottom text-start">
                            <h4 class="card-title">Aktivitas Produksi Terbaru</h4>
                        </div>
                        <div class="card-body p-0 text-start">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 font-bold">Ring Wax A1</h6>
                                        <small class="text-muted">Budi Santoso &bull; 2026-06-19</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="font-bold mb-1">450 pcs</div>
                                        <span class="badge bg-light-success text-success">Selesai</span>
                                    </div>
                                </li>
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 font-bold">Blade Wax B2</h6>
                                        <small class="text-muted">Citra Dewi &bull; 2026-06-19</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="font-bold mb-1">380 pcs</div>
                                        <span class="badge bg-light-success text-success">Selesai</span>
                                    </div>
                                </li>
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 font-bold">Vane Wax C1</h6>
                                        <small class="text-muted">Dedi Kurniawan &bull; 2026-06-19</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="font-bold mb-1">520 pcs</div>
                                        <span class="badge bg-light-primary text-primary">Dalam Proses</span>
                                    </div>
                                </li>
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 font-bold">Nozzle Wax D1</h6>
                                        <small class="text-muted">Hendra Wijaya &bull; 2026-06-19</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="font-bold mb-1">290 pcs</div>
                                        <span class="badge bg-light-primary text-primary">Dalam Proses</span>
                                    </div>
                                </li>
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 font-bold">Ring Wax A1</h6>
                                        <small class="text-muted">Budi Santoso &bull; 2026-06-18</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="font-bold mb-1">480 pcs</div>
                                        <span class="badge bg-light-success text-success">Selesai</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection

{{-- Untuk menggunakan js --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var options = {
            series: [{
                name: 'Aktual',
                data: [1800, 1920, 1850, 2050, 1950, 1750, 0]
            }],
            chart: {
                height: 300,
                type: 'area',
                toolbar: {
                    show: false
                },
            },
            colors: ['#435ebe'],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.3,
                    opacityTo: 0.1,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 2
            },
            xaxis: {
                categories: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            yaxis: {
                tickAmount: 4,
                min: 0,
                max: 2200
            },
            grid: {
                strokeDashArray: 4,
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart-produksi"), options);
        chart.render();
    </script>
@endpush