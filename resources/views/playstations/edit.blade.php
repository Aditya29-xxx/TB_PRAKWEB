@extends('layouts.app')

@section('title', 'Edit PlayStation')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('playstations.index') }}">Data PlayStation</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Edit PlayStation: {{ $playstation->kode_ps }}</h2>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <form action="{{ route('playstations.update', $playstation->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Kode PS</label>
                    <input type="text" name="kode_ps" class="form-control @error('kode_ps') is-invalid @enderror" value="{{ old('kode_ps', $playstation->kode_ps) }}">
                    @error('kode_ps')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis PS</label>
                    <select name="jenis_ps" class="form-select @error('jenis_ps') is-invalid @enderror">
                        <option value="PS3" {{ old('jenis_ps', $playstation->jenis_ps) == 'PS3' ? 'selected' : '' }}>PS3</option>
                        <option value="PS4" {{ old('jenis_ps', $playstation->jenis_ps) == 'PS4' ? 'selected' : '' }}>PS4</option>
                        <option value="PS5" {{ old('jenis_ps', $playstation->jenis_ps) == 'PS5' ? 'selected' : '' }}>PS5</option>
                    </select>
                    @error('jenis_ps')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Harga per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control @error('harga_per_jam') is-invalid @enderror" value="{{ old('harga_per_jam', $playstation->harga_per_jam) }}">
                    @error('harga_per_jam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="Tersedia" {{ old('status', $playstation->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Disewa" {{ old('status', $playstation->status) == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning shadow-sm p-2 text-white fw-bold">
                        <i class="fas fa-save me-1"></i> Update PlayStation
                    </button>
                    <a href="{{ route('playstations.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
