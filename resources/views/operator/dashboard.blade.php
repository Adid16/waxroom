{{-- Inlcude layout utama (Sidebar dan footer) --}}
@extends('layouts.app')

{{-- Set title berdasarkan page --}}
@section('title', 'Dashboard Operator')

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
    .bg-pastel-orange { background-color: #ff9f43; }

    .btn-dark-navy {
        background-color: #1e293b;
        border-color: #1e293b;
        color: #ffffff;
    }

    .btn-dark-navy:hover {
        background-color: #0f172a;
        color: #ffffff;
    }

    .btn-outline-orange {
        border: 1px solid #ff9f43;
        color: #ff9f43;
        background-color: transparent;
    }

    .btn-outline-orange:hover {
        background-color: #fff8eb;
        color: #ff9f43;
    }

    .submission-item {
        background-color: #f8f9fa;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }
</style>
@endpush

{{-- Isi content --}}
@section('content')

    <div class="page-heading">
        <div class="page-title">
            <div class="row mb-4">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard Operator</h3>
                    <p class="text-subtitle text-muted">Selamat datang, Budi Santoso</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first d-flex justify-content-end align-items-start">
                    <span class="badge bg-light-primary text-primary px-3 py-2 rounded-pill" style="font-size: 0.9rem;">
                        <i class="bi bi-clock me-1"></i> Shift Pagi &bull; Mesin Injeksi 01
                    </span>
                </div>
            </div>
        </div>

        <section class="section">
            <!-- Summary Cards -->
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <!-- d-flex justify-content-between untuk memisahkan teks ke kiri, icon ke kanan -->
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-extrabold mb-1">450</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Output Hari Ini</span>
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
                                <h3 class="font-extrabold mb-1">500</h3>
                                <span class="text-muted font-semibold" style="font-size: 0.85rem;">Target Hari Ini</span>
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
                            <div class="custom-icon-box bg-pastel-orange">
                                <i class="bi bi-exclamation-triangle text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Form Input Kiri -->
                <div class="col-12 col-lg-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header border-bottom bg-transparent pt-4 pb-3">
                            <h4 class="card-title m-0">Input Hasil Injection</h4>
                        </div>
                        <div class="card-body pt-4">
                            <form action="#" method="POST">
                                <div class="form-group mb-3">
                                    <label for="mesin" class="form-label font-bold text-dark">Mesin</label>
                                    <select class="form-select text-muted" id="mesin" name="mesin">
                                        <option value="" disabled selected>Pilih mesin</option>
                                        <option value="1">Mesin Injeksi 01</option>
                                        <option value="2">Mesin Injeksi 02</option>
                                    </select>
                                </div>
                                <div class="form-group mb-4">
                                    <label for="produk" class="form-label font-bold text-dark">Produk</label>
                                    <select class="form-select text-muted" id="produk" name="produk">
                                        <option value="" disabled selected>Pilih produk</option>
                                        <option value="A1">Ring Wax A1</option>
                                        <option value="B2">Blade Wax B2</option>
                                    </select>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <div class="form-group m-0">
                                            <label for="jumlah" class="form-label font-bold text-dark">Jumlah (pcs)</label>
                                            <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-0">
                                            <label for="defect" class="form-label font-bold text-dark">Defect (pcs)</label>
                                            <input type="number" class="form-control" id="defect" name="defect" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <label for="catatan" class="form-label font-bold text-dark">Catatan</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="4" placeholder="Catatan tambahan..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-dark-navy w-100 py-2 font-bold rounded-3">Simpan Data Produksi</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Panel Kanan -->
                <div class="col-12 col-lg-6">
                    <!-- Riwayat Submission -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header border-bottom bg-transparent pt-4 pb-3">
                            <h4 class="card-title m-0">Riwayat Submission</h4>
                        </div>
                        <div class="card-body pt-4">
                            <div class="submission-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 font-bold text-dark">Ring Wax A1</h6>
                                    <small class="text-muted">2026-06-19</small>
                                </div>
                                <div class="text-end">
                                    <div class="font-bold mb-1 text-dark">450 pcs</div>
                                    <span class="badge bg-light-success text-success px-2 rounded-pill">Selesai</span>
                                </div>
                            </div>
                            <div class="submission-item d-flex justify-content-between align-items-center mb-0">
                                <div>
                                    <h6 class="mb-1 font-bold text-dark">Ring Wax A1</h6>
                                    <small class="text-muted">2026-06-18</small>
                                </div>
                                <div class="text-end">
                                    <div class="font-bold mb-1 text-dark">480 pcs</div>
                                    <span class="badge bg-light-success text-success px-2 rounded-pill">Selesai</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Kendala -->
                    <div class="card shadow-sm">
                        <div class="card-header border-bottom bg-transparent pt-4 pb-3">
                            <h4 class="card-title m-0">Laporan Kendala</h4>
                        </div>
                        <div class="card-body pt-4">
                            <form action="#" method="POST">
                                <div class="form-group mb-4">
                                    <textarea class="form-control" id="kendala" name="kendala" rows="4" placeholder="Jelaskan kendala yang dialami..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-outline-orange w-100 py-2 font-bold rounded-3">Kirim Laporan Kendala</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection

{{-- Untuk menggunakan js --}}
@push('scripts')
    {{-- Tambahkan script khusus halaman ini jika diperlukan --}}
@endpush