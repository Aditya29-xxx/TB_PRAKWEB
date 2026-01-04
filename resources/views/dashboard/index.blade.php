@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p class="text-muted">Kilas balik performa rental hari ini.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-gamepad text-primary fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total PS</h6>
                    <h3 class="fw-bold mb-0">{{ $totalPs }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-success">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">PS Tersedia</h6>
                    <h3 class="fw-bold mb-0">{{ $pstersedia }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-clock text-warning fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Transaksi Aktif</h6>
                    <h3 class="fw-bold mb-0">{{ $transaksiAktif }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <div class="d-flex align-items-center">
                <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-wallet text-info fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Revenue Hari Ini</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Aksi Cepat</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('transactions.create') }}" class="btn btn-outline-primary w-100 p-3">
                        <i class="fas fa-plus-circle d-block mb-2 fs-3"></i>
                        Input Rental Baru
                    </a>
                </div>
                @if(Auth::user()->isAdmin())
                <div class="col-md-4">
                    <a href="{{ route('playstations.index') }}" class="btn btn-outline-info w-100 p-3">
                        <i class="fas fa-gamepad d-block mb-2 fs-3"></i>
                        Kelola PlayStation
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-success w-100 p-3">
                        <i class="fas fa-file-invoice d-block mb-2 fs-3"></i>
                        Lihat Laporan
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-4">Status Operasional</h5>
            <div class="d-flex justify-content-between mb-3">
                <span>Sistem Status</span>
                <span class="badge bg-success">Online</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span>Database</span>
                <span class="badge bg-success">Connected</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Waktu Server</span>
                <span class="small">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
