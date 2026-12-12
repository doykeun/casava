<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembelianRequest;
use App\Http\Resources\PembelianResource;
use App\Models\Pembelian;
use App\Services\LayananKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Mengurus pembelian bahan baku dari pemasok.
 * Setiap pembelian otomatis tercatat sebagai pengeluaran keuangan.
 */
class PembelianController extends Controller
{
    public function __construct(private LayananKeuangan $keuangan)
    {
    }

    /**
     * Daftar pembelian dengan filter tanggal dan pemasok.
     */
    public function index(Request $request)
    {
        $kueri = Pembelian::query()->with('pemasok');

        if ($request->filled('dari')) {
            $kueri->whereDate('tanggal', '>=', $request->query('dari'));
        }

        if ($request->filled('sampai')) {
            $kueri->whereDate('tanggal', '<=', $request->query('sampai'));
        }

        if ($request->filled('pemasok_id')) {
            $kueri->where('pemasok_id', $request->query('pemasok_id'));
        }

        $kueri->orderByDesc('tanggal')->orderByDesc('id');
        $perHalaman = (int) $request->query('per_halaman', 15);

        return $this->denganHalaman(
            $kueri->paginate($perHalaman),
            'Daftar pembelian berhasil diambil.',
            fn ($pembelian) => (new PembelianResource($pembelian))->resolve(),
        );
    }

    /**
     * Mencatat pembelian baru beserta pengeluarannya.
     */
    public function simpan(PembelianRequest $request)
    {
        $data = $request->validated();
        $data['satuan'] = $data['satuan'] ?? 'kg';
        $data['pengguna_id'] = $request->user()->id;
        // Total dihitung otomatis: jumlah x harga satuan.
        $data['total'] = round((float) $data['jumlah'] * (float) $data['harga_satuan'], 2);

        // Dibungkus transaksi database: bila pencatatan keuangan gagal,
        // data pembelian juga dibatalkan.
        $pembelian = DB::transaction(function () use ($data, $request) {
            $pembelian = Pembelian::create($data);

            $this->keuangan->catatPengeluaranPembelian($pembelian, $request->user()->id);

            return $pembelian;
        });

        return $this->sukses(
            new PembelianResource($pembelian->load('pemasok')),
            'Pembelian berhasil dicatat.',
            201,
        );
    }
}
