@extends('layouts.app')

@section('title', 'Laporan Rental')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Laporan Rental PlayStation</h2>
    <p class="text-muted">Filter dan analisis pendapatan rental Anda.</p>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="{{ route('reports.generate') }}" method="POST">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ $filter['tanggal_dari'] ?? date('Y-m-01') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ $filter['tanggal_sampai'] ?? date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 p-2">
                        <i class="fas fa-filter me-1"></i> Tampilkan Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@isset($transactions)
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3 bg-primary text-white border-0 shadow-sm">
            <h6 class="small mb-1 opa-7">Total Transaksi Selesai</h6>
            <h3 class="fw-bold mb-0">{{ $transactions->count() }}</h3>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3 bg-success text-white border-0 shadow-sm">
            <h6 class="small mb-1 opa-7">Total Pendapatan (Revenue)</h6>
            <h3 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Tgl Sewa</th>
                        <th>PlayStation</th>
                        <th>Pelanggan</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th class="pe-4">Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-4">{{ $trx->tanggal_sewa->format('d/m/Y') }}</td>
                        <td>{{ $trx->playstation->kode_ps }} ({{ $trx->playstation->jenis_ps }})</td>
                        <td>{{ $trx->customer->nama }}</td>
                        <td>{{ $trx->durasi }} menit</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                        <td class="pe-4">{{ $trx->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada data transaksi ditemukan untuk periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 text-end py-3">
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </button>
    </div>
</div>
@endisset

@endsection

@push('scripts')
<style>
    @media print {
        .navbar, .sidebar, .card-body form, .card-footer { display: none !important; }
        .col-md-9 { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        body { background: white !important; }
        .card { box-shadow: none !important; border: 1px solid #eee !important; }
    }
</style>
@endpush
