@extends('layouts.app')

@section('title', 'Transaksi Rental')

@section('content')
<style>
    @keyframes pulse-opacity {
        0% { opacity: 1; }
        50% { opacity: 0.4; }
        100% { opacity: 1; }
    }
    .blink-active {
        animation: pulse-opacity 2s infinite ease-in-out;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Transaksi Rental</h2>
        <p class="text-muted">Pantau aktivitas rental yang sedang berjalan.</p>
    </div>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i> Input Rental Baru
    </a>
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
                        <th>Jam Mulai</th>
                        <th>Jam Akhir</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-4">{{ $trx->tanggal_sewa->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $trx->playstation->kode_ps }}</div>
                            <small class="text-muted">{{ $trx->playstation->jenis_ps }}</small>
                        </td>
                        <td>{{ $trx->customer->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->jam_mulai)->format('H:i') }}</td>
                        <td>{{ $trx->jam_selesai ? \Carbon\Carbon::parse($trx->jam_selesai)->format('H:i') : '-' }}</td>
                        <td>{{ $trx->durasi ? $trx->durasi . ' mnt' : '-' }}</td>
                        <td>{{ $trx->total_biaya ? 'Rp ' . number_format($trx->total_biaya, 0, ',', '.') : '-' }}</td>
                        <td>
                            @if($trx->status == 'Aktif')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 blink-active">Aktif</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success px-3">Selesai</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm">
                                @if($trx->status == 'Aktif')
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#completeModal{{ $trx->id }}" title="Selesaikan">
                                    <i class="fas fa-check-double"></i>
                                </button>
                                @endif
                                <a href="{{ route('transactions.receipt', $trx->id) }}" class="btn btn-sm btn-outline-info" title="Cetak Nota" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-dark" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Belum ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

{{-- Modal Section - Dipindahkan ke luar Table agar tidak flickering/error klik --}}
@foreach($transactions as $trx)
    @if($trx->status == 'Aktif')
    <div class="modal fade" id="completeModal{{ $trx->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Selesaikan Rental</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('transactions.complete', $trx->id) }}" method="POST">
                    @csrf
                    <div class="modal-body text-start p-4">
                        <p class="text-muted mb-4 small">Selesaikan transaksi untuk PlayStation <strong>{{ $trx->playstation->kode_ps }}</strong>.</p>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control form-control-lg" value="{{ now()->format('H:i') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm">Hitung & Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach

@endsection
