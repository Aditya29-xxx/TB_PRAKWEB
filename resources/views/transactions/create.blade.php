@extends('layouts.app')

@section('title', 'Input Rental Baru')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transaksi</a></li>
            <li class="breadcrumb-item active">Rental Baru</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Input Rental Baru</h2>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Pilih PlayStation (Hanya Tersedia)</label>
                        <select name="playstation_id" class="form-select @error('playstation_id') is-invalid @enderror" id="ps_select">
                            <option value="" data-price="0">Pilih Unit PS</option>
                            @foreach($playstations as $ps)
                                <option value="{{ $ps->id }}" data-price="{{ $ps->harga_per_jam }}" {{ old('playstation_id') == $ps->id ? 'selected' : '' }}>
                                    {{ $ps->kode_ps }} ({{ $ps->jenis_ps }}) - Rp {{ number_format($ps->harga_per_jam, 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>
                        @error('playstation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Pilih Pelanggan</label>
                        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                            <option value="">Pilih Pelanggan</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->nama }} ({{ $customer->no_hp }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Tanggal Sewa Mulai</label>
                        <input type="date" name="tanggal_sewa" id="tanggal_mulai" class="form-control @error('tanggal_sewa') is-invalid @enderror" value="{{ old('tanggal_sewa', date('Y-m-d')) }}">
                        @error('tanggal_sewa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Tanggal Sewa Selesai (Opsional)</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai', date('Y-m-d')) }}">
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Jam Mulai Rental</label>
                        <input type="time" name="jam_mulai" id="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror" value="{{ old('jam_mulai', date('H:i')) }}">
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Jam Akhir Rental (Opsional)</label>
                        <input type="time" name="jam_selesai" id="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror" value="{{ old('jam_selesai') }}">
                        <p class="text-muted" style="font-size: 0.75rem;">* Kosongkan jika ingin sistem "Running Time" (stop manual)</p>
                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="bg-light p-4 rounded-4 mb-4 text-center border">
                    <div id="calculation_detail" class="mb-2 small text-muted d-none">
                        Estimasi Durasi: <span id="label_durasi">0</span> menit
                    </div>
                    <p class="text-muted small mb-1">Total Biaya Rental</p>
                    <h3 class="fw-bold mb-0 text-primary" id="price_total">Rp 0</h3>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary shadow-sm p-3 fw-bold">
                        <i class="fas fa-play-circle me-1"></i> Mulai Rental
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-light">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const psSelect = document.getElementById('ps_select');
    const tglMulai = document.getElementById('tanggal_mulai');
    const tglSelesai = document.getElementById('tanggal_selesai');
    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');
    
    const priceIndicator = document.getElementById('price_total');
    const durasiIndicator = document.getElementById('label_durasi');
    const calcDetail = document.getElementById('calculation_detail');

    function calculateEstimatedTotal() {
        const selectedOption = psSelect.options[psSelect.selectedIndex];
        const pricePerHour = parseInt(selectedOption.getAttribute('data-price')) || 0;
        
        // Auto-sync tanggal selesai jika kosong
        if (!tglSelesai.value) tglSelesai.value = tglMulai.value;

        if (!jamSelesai.value) {
            priceIndicator.innerHTML = pricePerHour > 0 ? `Rp ${pricePerHour.toLocaleString('id-ID')} / jam` : 'Rp 0';
            priceIndicator.classList.remove('text-danger', 'text-primary');
            calcDetail.classList.add('d-none');
            return;
        }

        // Pastikan semua field terisi
        if (tglMulai.value && jamMulai.value && tglSelesai.value && jamSelesai.value) {
            const start = new Date(`${tglMulai.value}T${jamMulai.value}`);
            const end = new Date(`${tglSelesai.value}T${jamSelesai.value}`);

            const diffMs = end - start;
            
            if (diffMs <= 0) {
                priceIndicator.innerHTML = 'Waktu Selesai Harus Lebih Besar';
                priceIndicator.classList.add('text-danger');
                calcDetail.classList.add('d-none');
            } else {
                const diffMins = Math.floor(diffMs / 60000);
                const diffHours = diffMins / 60;
                const totalCost = Math.round(diffHours * pricePerHour);

                durasiIndicator.innerHTML = diffMins;
                priceIndicator.innerHTML = `Rp ${totalCost.toLocaleString('id-ID')}`;
                priceIndicator.classList.remove('text-danger');
                priceIndicator.classList.add('text-primary');
                calcDetail.classList.remove('d-none');
            }
        }
    }

    // Pasang Event Listeners
    [psSelect, tglMulai, tglSelesai, jamMulai, jamSelesai].forEach(el => {
        el.addEventListener('change', calculateEstimatedTotal);
        // Tambahkan keyup untuk input jam/tanggal jika ketik manual
        el.addEventListener('keyup', calculateEstimatedTotal);
    });

    // Jalankan sekali saat load
    calculateEstimatedTotal();
</script>
@endpush
@endsection
