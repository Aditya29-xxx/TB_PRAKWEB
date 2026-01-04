<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Rental - {{ $transaction->playstation->kode_ps }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 0 auto; color: #333; }
        .header { text-align: center; border-bottom: 2px dashed #000; padding: 10px 0; margin-bottom: 15px; }
        .logo { font-weight: bold; font-size: 20px; }
        .content { margin-bottom: 15px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 13px; }
        .total { border-top: 2px dashed #000; padding-top: 10px; font-size: 16px; font-weight: bold; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Sekarang</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer;">Tutup</button>
    </div>

    <div class="header">
        <div class="logo">RENTAL PS</div>
        <div>Jl. Gamer No. 123, Indonesia</div>
        <div>Telp: 0812-3456-7890</div>
    </div>

    <div class="content">
        <div class="row">
            <span>Tgl Rental:</span>
            <span>{{ $transaction->tanggal_sewa->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span>Unit PS:</span>
            <span>{{ $transaction->playstation->kode_ps }} ({{ $transaction->playstation->jenis_ps }})</span>
        </div>
        <div class="row">
            <span>Pelanggan:</span>
            <span>{{ $transaction->customer->nama }}</span>
        </div>
        <div class="row">
            <span>Kasir:</span>
            <span>{{ $transaction->user->name }}</span>
        </div>
        <hr style="border: 0; border-top: 1px dashed #000;">
        <div class="row">
            <span>Jam Mulai:</span>
            <span>{{ \Carbon\Carbon::parse($transaction->jam_mulai)->format('H:i') }}</span>
        </div>
        <div class="row">
            <span>Jam Selesai:</span>
            <span>{{ $transaction->jam_selesai ? \Carbon\Carbon::parse($transaction->jam_selesai)->format('H:i') : '-' }}</span>
        </div>
        <div class="row">
            <span>Durasi:</span>
            <span>{{ $transaction->durasi ? $transaction->durasi . ' Menit' : '-' }}</span>
        </div>
    </div>

    @if($transaction->status == 'Selesai')
    <div class="total">
        <div class="row">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaction->total_biaya, 0, ',', '.') }}</span>
        </div>
    </div>
    @else
    <div class="total" style="text-align: center; color: red;">
        STATUS: MASIH AKTIF
    </div>
    @endif

    <div class="footer">
        <div>Terima kasih atas kunjungan Anda</div>
        <div>Simpan nota ini sebagai bukti sewa</div>
        <div style="margin-top: 5px; font-style: italic;">#Powered by RentalPS</div>
    </div>

    <script>
        // Auto print if needed
        // window.onload = window.print;
    </script>
</body>
</html>
