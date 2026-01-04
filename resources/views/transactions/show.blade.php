@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transaksi</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Detail Transaksi #{{ $transaction->id }}</h2>
        <div>
            @if($transaction->status == 'Aktif')
                <span class="badge bg-warning p-2 px-3">Status: Aktif</span>
            @else
                <span class="badge bg-success p-2 px-3">Status: Selesai</span>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-4">Informasi Rental</h5>
            <div class="row mb-3">
                <div class="col-sm-5 text-muted">Mulai Rental</div>
                <div class="col-sm-7 fw-bold">
                    {{ $transaction->tanggal_sewa->format('d/m/Y') }} 
                    <span class="text-primary">({{ \Carbon\Carbon::parse($transaction->jam_mulai)->format('H:i') }})</span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-5 text-muted">Selesai Rental</div>
                <div class="col-sm-7 fw-bold">
                    {{ $transaction->tanggal_selesai ? $transaction->tanggal_selesai->format('d/m/Y') : '-' }} 
                    <span class="text-danger">({{ $transaction->jam_selesai ? \Carbon\Carbon::parse($transaction->jam_selesai)->format('H:i') : 'Aktif' }})</span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-5 text-muted">Durasi Rental</div>
                <div class="col-sm-7 fw-bold">{{ $transaction->durasi ? $transaction->durasi . ' Menit' : '-' }}</div>
            </div>
            <hr>
            <div class="row mb-0">
                <div class="col-sm-5 text-muted fs-5">Total Biaya</div>
                <div class="col-sm-7 fw-bold fs-5 text-success">
                    Rp {{ $transaction->total_biaya ? number_format($transaction->total_biaya, 0, ',', '.') : '-' }}
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-4">Informasi Unit & Kasir</h5>
            <div class="row mb-3">
                <div class="col-sm-5 text-muted">Kode PlayStation</div>
                <div class="col-sm-7 fw-bold">{{ $transaction->playstation->kode_ps }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-5 text-muted">Jenis</div>
                <div class="col-sm-7"><span class="badge bg-dark">{{ $transaction->playstation->jenis_ps }}</span></div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-5 text-muted">Harga / Jam</div>
                <div class="col-sm-7">Rp {{ number_format($transaction->playstation->harga_per_jam, 0, ',', '.') }}</div>
            </div>
            <hr>
            <div class="row mb-0">
                <div class="col-sm-5 text-muted">Kasir Bertugas</div>
                <div class="col-sm-7 fw-bold">{{ $transaction->user->name }} ({{ $transaction->user->email }})</div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4 mb-4 bg-light border border-primary border-opacity-25">
            <h5 class="fw-bold mb-4">Informasi Pelanggan</h5>
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-block">
                    <i class="fas fa-user-tie text-primary fs-1"></i>
                </div>
            </div>
            <h4 class="text-center fw-bold">{{ $transaction->customer->nama }}</h4>
            <p class="text-center text-muted mb-4">{{ $transaction->customer->no_hp }}</p>
            <div class="p-3 bg-white rounded-3 shadow-sm">
                <p class="small text-muted mb-1">Alamat :</p>
                <p class="mb-0 small">{{ $transaction->customer->alamat }}</p>
            </div>
        </div>
        
        <div class="d-grid gap-2">
            <a href="{{ route('transactions.receipt', $transaction->id) }}" target="_blank" class="btn btn-outline-info p-3 fw-bold">
                <i class="fas fa-print me-2"></i> Cetak Nota
            </a>
            <a href="{{ route('transactions.index') }}" class="btn btn-light p-3">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection
