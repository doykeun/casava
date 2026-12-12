<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $penjualan->nomor_nota }}</title>
    <style>
        /* Gaya khusus nota (ukuran kertas A5). */
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #17233B; }
        h1 { font-size: 16px; margin: 0; color: #1E3557; }
        .muted { color: #758198; font-size: 10px; }
        hr { border: none; border-top: 1px dashed #758198; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { padding: 4px 2px; text-align: left; vertical-align: top; }
        th { border-bottom: 1px solid #E6EBF2; }
        td.angka, th.angka { text-align: right; }
        .total { text-align: right; font-size: 13px; font-weight: bold; color: #1E3557; }
        .kotak { width: 100%; }
        .kotak td { border: none; padding: 2px 0; }
    </style>
</head>
<body>
    {{-- Kepala nota: identitas usaha. --}}
    <h1>{{ $profil->nama_usaha }}</h1>
    @if ($profil->alamat)<div class="muted">{{ $profil->alamat }}</div>@endif
    <div class="muted">
        @if ($profil->telepon) Telp: {{ $profil->telepon }} @endif
        @if ($profil->email) &middot; {{ $profil->email }} @endif
    </div>

    <hr>

    <table class="kotak">
        <tr>
            <td><strong>No. Nota:</strong> {{ $penjualan->nomor_nota }}</td>
            <td style="text-align: right;">
                <strong>Tanggal:</strong>
                {{ $penjualan->tanggal?->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>Pelanggan:</strong>
                {{ $penjualan->pelanggan?->nama ?? 'Pelanggan Umum' }}
            </td>
            <td style="text-align: right;">
                <strong>Metode:</strong> {{ ucfirst($penjualan->metode_pembayaran) }}
            </td>
        </tr>
        @if ($penjualan->jatuh_tempo)
            <tr>
                <td colspan="2">
                    <strong>Jatuh Tempo:</strong>
                    {{ $penjualan->jatuh_tempo->translatedFormat('d F Y') }}
                </td>
            </tr>
        @endif
    </table>

    <hr>

    {{-- Rincian barang yang dibeli. --}}
    <table>
        <thead>
            <tr>
                <th>Barang</th>
                <th class="angka">Harga</th>
                <th class="angka">Jumlah</th>
                <th class="angka">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualan->detail as $baris)
                <tr>
                    <td>{{ $baris->nama_produk }}</td>
                    <td class="angka">Rp{{ number_format((float) $baris->harga_satuan, 0, ',', '.') }}</td>
                    <td class="angka">{{ rtrim(rtrim(number_format((float) $baris->jumlah, 2, ',', '.'), '0'), ',') }}</td>
                    <td class="angka">Rp{{ number_format((float) $baris->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    {{-- Ringkasan nilai nota. --}}
    <table class="kotak">
        <tr>
            <td>Subtotal</td>
            <td class="angka">Rp{{ number_format((float) $penjualan->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if ((float) $penjualan->diskon > 0)
            <tr>
                <td>Diskon</td>
                <td class="angka">- Rp{{ number_format((float) $penjualan->diskon, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td class="total">TOTAL</td>
            <td class="total">Rp{{ number_format((float) $penjualan->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Dibayar</td>
            <td class="angka">Rp{{ number_format((float) $penjualan->jumlah_dibayar, 0, ',', '.') }}</td>
        </tr>
        @if ((float) $penjualan->sisa_tagihan > 0)
            <tr>
                <td><strong>Sisa Tagihan</strong></td>
                <td class="angka"><strong>Rp{{ number_format((float) $penjualan->sisa_tagihan, 0, ',', '.') }}</strong></td>
            </tr>
        @endif
    </table>

    @if ($penjualan->catatan)
        <hr>
        <div class="muted">Catatan: {{ $penjualan->catatan }}</div>
    @endif

    @if ($profil->catatan_nota)
        <hr>
        <div class="muted" style="text-align: center;">{{ $profil->catatan_nota }}</div>
    @endif
</body>
</html>
