<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $data['judul'] }}</title>
    <style>
        /* Gaya dasar agar laporan rapi saat dicetak/diubah ke PDF. */
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 12px; color: #17233B; }
        h1 { font-size: 18px; margin: 0 0 2px; color: #1E3557; }
        h2 { font-size: 15px; margin: 14px 0 4px; }
        .muted { color: #758198; font-size: 11px; }
        hr { border: none; border-top: 1px solid #E6EBF2; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #E6EBF2; padding: 6px 8px; text-align: left; }
        th { background: #EAF1FF; color: #1E3557; }
        td.angka { text-align: right; }
    </style>
</head>
<body>
    {{-- Kepala laporan: identitas usaha dari profil usaha. --}}
    <h1>{{ $profil->nama_usaha }}</h1>
    @if ($profil->alamat)
        <div class="muted">{{ $profil->alamat }}</div>
    @endif
    <div class="muted">
        @if ($profil->telepon) Telp: {{ $profil->telepon }} @endif
        @if ($profil->email) &middot; {{ $profil->email }} @endif
    </div>

    <hr>

    <h2>{{ $data['judul'] }}</h2>
    <div class="muted">
        Periode:
        {{ $dari ? \Illuminate\Support\Carbon::parse($dari)->translatedFormat('d F Y') : 'Awal' }}
        s.d.
        {{ $sampai ? \Illuminate\Support\Carbon::parse($sampai)->translatedFormat('d F Y') : 'Sekarang' }}
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($data['header'] as $kolom)
                    <th>{{ $kolom }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($data['baris'] as $baris)
                <tr>
                    @foreach ($baris as $nilai)
                        @if (is_numeric($nilai))
                            <td class="angka">{{ number_format((float) $nilai, 0, ',', '.') }}</td>
                        @else
                            <td>{{ $nilai }}</td>
                        @endif
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($data['header']) }}">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="muted" style="margin-top: 14px;">
        Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
</body>
</html>
