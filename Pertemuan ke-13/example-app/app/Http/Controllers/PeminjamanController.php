<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function __construct(
        private readonly PeminjamanService $peminjamanService,
    ) {}

    public function index(): JsonResponse
    {
        // Eager loading with('buku') mencegah masalah query N+1
        $data = Peminjaman::with('buku')->latest()->get();

        return response()->json(['data' => $data]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'isbn' => ['required', 'string'],
            'nama_anggota' => ['required', 'string', 'max:255'],
        ]);

        $peminjaman = $this->peminjamanService->pinjam(
            $validated['isbn'],
            $validated['nama_anggota'],
        );

        return response()->json([
            'data' => $peminjaman->load('buku'),
            'aturan_denda' => $this->peminjamanService->namaAturanDenda(),
            'denda_per_hari' => $this->peminjamanService->tarifDendaPerHari(),
        ], 201);
    }
}
