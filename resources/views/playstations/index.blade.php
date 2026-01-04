@extends('layouts.app')

@section('title', 'Data PlayStation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Manajemen PlayStation</h2>
        <p class="text-muted">Kelola armada PlayStation yang tersedia.</p>
    </div>
    <a href="{{ route('playstations.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i> Tambah PlayStation
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Kode PS</th>
                        <th>Jenis PS</th>
                        <th>Status</th>
                        <th>Harga / Jam</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($playstations as $ps)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">{{ $ps->kode_ps }}</td>
                        <td>
                            <span class="badge rounded-pill bg-dark">{{ $ps->jenis_ps }}</span>
                        </td>
                        <td>
                            @if($ps->status == 'Tersedia')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success px-3">Tersedia</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3">Disewa</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($ps->harga_per_jam, 0, ',', '.') }}</td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm">
                                <a href="{{ route('playstations.edit', $ps->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('playstations.destroy', $ps->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus PlayStation ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada data PlayStation.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($playstations->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $playstations->links() }}
    </div>
    @endif
</div>
@endsection
