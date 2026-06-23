{{-- Inlcude layout utama --}}
@extends('layouts.app')

{{-- Set title --}}
@section('title', 'Dashboard Supervisor')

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
    
    .custom-icon-box i {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.75rem !important;
        line-height: 0 !important;
        margin: 0 !important;
    }

    /* Warna Background Custom */
    .bg-pastel-blue { background-color: #55c6e8; }
    .bg-pastel-green { background-color: #5ddab4; }
    .bg-pastel-purple { background-color: #9694ff; }
    .bg-pastel-orange { background-color: #ff9f43; }

    .machine-card { border-top: 4px solid transparent; }
    .machine-active { border-top-color: #5ddab4; }
    .machine-maintenance { border-top-color: #ff9f43; }
    .machine-idle { border-top-color: #aeb4b9; }

    .btn-approval { padding: 0.4rem 1rem; font-weight: 600; border-radius: 0.4rem; }
</style>
@endpush

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <h3>Dashboard Supervisor</h3>
        <p class="text-subtitle text-muted">Monitoring dan approval produksi wax injection</p>
    </div>

    <section class="section">
        <!-- Summary Cards -->
        <div class="row row-cols-1 row-cols-md-4 g-4 mb-4">
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="font-extrabold mb-1">1.640</h3>
                            <span class="text-muted font-semibold" style="font-size: 0.85rem;">Total Produksi</span>
                        </div>
                        <div class="custom-icon-box bg-pastel-blue"><i class="bi bi-box-seam text-white"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="font-extrabold mb-1">2.000</h3>
                            <span class="text-muted font-semibold" style="font-size: 0.85rem;">Target Harian</span>
                        </div>
                        <div class="custom-icon-box bg-pastel-green"><i class="bi bi-bullseye text-white"></i></div>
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
                        <div class="custom-icon-box bg-pastel-purple"><i class="bi bi-speedometer2 text-white"></i></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="font-extrabold mb-1">3</h3>
                            <span class="text-muted font-semibold" style="font-size: 0.85rem;">Menunggu Approval</span>
                        </div>
                        <div class="custom-icon-box bg-pastel-orange"><i class="bi bi-activity text-white"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monitor Mesin Real-time -->
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h4>Monitor Mesin Real-time</h4></div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-4 g-3">
                    @foreach(['M-01', 'M-02', 'M-03', 'M-04', 'M-05', 'M-06', 'M-07', 'M-08'] as $mesin)
                    <div class="col">
                        <div class="card shadow-none border machine-card {{ $mesin == 'M-03' ? 'machine-maintenance' : ($mesin == 'M-05' ? 'machine-idle' : 'machine-active') }}">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="m-0 font-bold">{{ $mesin }}</h6>
                                    <span class="badge {{ $mesin == 'M-03' ? 'bg-light-warning text-warning' : ($mesin == 'M-05' ? 'bg-light-secondary text-secondary' : 'bg-light-success text-success') }}">
                                        {{ $mesin == 'M-03' ? 'Maintenance' : ($mesin == 'M-05' ? 'Idle' : 'Aktif') }}
                                    </span>
                                </div>
                                <p class="small m-0 text-muted"><i class="bi bi-thermometer-half"></i> Suhu: 72°C</p>
                                <p class="small m-0 text-muted"><i class="bi bi-speedometer"></i> Tekanan: 85 bar</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Approval Laporan -->
            <div class="col-12 col-xl-7">
                <div class="card shadow-sm">
                    <div class="card-header"><h4>Approval Laporan</h4></div>
                    <div class="card-body">
                        @foreach([['name' => 'Budi Santoso', 'qty' => 450], ['name' => 'Citra Dewi', 'qty' => 380], ['name' => 'Dedi Kurniawan', 'qty' => 520]] as $item)
                        <div class="card border mb-3 shadow-none">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="font-bold mb-1">{{ $item['name'] }}</h6>
                                    <p class="small text-muted m-0">Mesin Injeksi 01 • 2026-06-19</p>
                                    <p class="small text-muted m-0">Qty: {{ $item['qty'] }} pcs | Defect: 5 pcs</p>
                                </div>
                                <div>
                                    <button class="btn btn-outline-success btn-approval"><i class="bi bi-check-lg"></i> Setujui</button>
                                    <button class="btn btn-outline-danger btn-approval"><i class="bi bi-x-lg"></i> Tolak</button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Performa & Checklist -->
            <div class="col-12 col-xl-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-header"><h4>Performa Mesin</h4></div>
                    <div class="card-body">
                        <div id="chart-performa"></div>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-header"><h4>Checklist Kualitas</h4></div>
                    <div class="card-body">
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Suhu mesin dalam batas normal</label></div>
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Tekanan injeksi sesuai standar</label></div>
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox"><label class="form-check-label">Cycle time tidak melebihi batas</label></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    var options = {
        series: [{ name: 'Produksi', data: [450, 480, 600, 550, 480, 600] }],
        chart: { type: 'bar', height: 250, toolbar: { show: false } },
        xaxis: { categories: ['M01', 'M02', 'M04', 'M06', 'M07', 'M08'] },
        colors: ['#435ebe']
    };
    new ApexCharts(document.querySelector("#chart-performa"), options).render();
</script>
@endpush