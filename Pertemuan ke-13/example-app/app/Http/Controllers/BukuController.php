<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Resources\BukuResource;
use App\Services\PeminjamanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illumianate\Http\Request;

class BukuController extends Controller
{
    public function __construct(
        private readonly PeminjamanService $peminjamanService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $bahasa = $request->query('bahasa');
        $bahasa = is_string($bahasa) && trim($bahasa) !== '' ? trim($bahasa) : null;

        return BukuResource::collection($this->peminjamanService->daftarBuku($bahasa));
    }

    public function show(string $isbn): BukuResource
    {
        return new BukuResource($this->peminjamanService->cariBuku($isbn));
    }

    public function store(StoreBukuRequest $request): JsonResponse
    {
        $buku = $this->peminjamanService->tambahBuku($request->validated());

        return (new BukuResource($buku))
            ->response()
            ->setStatusCode(201);
    }
}
