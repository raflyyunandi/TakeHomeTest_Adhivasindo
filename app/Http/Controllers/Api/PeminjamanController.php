<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $q = trim((string) $request->query('q', ''));
        $idPembaca = $request->query('id_pembaca');
        $isbn = $request->query('isbn');

        $query = Peminjaman::query()->with(['pembaca', 'buku']);

        if ($idPembaca !== null && $idPembaca !== '') {
            $query->where('id_pembaca', $idPembaca);
        }

        if ($isbn !== null && $isbn !== '') {
            $query->where('isbn', $isbn);
        }

        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder
                    ->where('id_peminjaman', 'like', '%' . $q . '%')
                    ->orWhere('isbn', 'like', '%' . $q . '%');
            });
        }

        $paginator = $query->orderByDesc('tanggal_pinjam')->orderByDesc('id_peminjaman')->paginate($perPage);

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pembaca' => ['required', 'integer', 'exists:pembaca,id_pembaca'],
            'isbn' => ['required', 'string', 'max:20', 'exists:buku,isbn'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        $peminjaman = Peminjaman::query()->create($validated);
        $peminjaman->load(['pembaca', 'buku']);

        return response()->json(['data' => $peminjaman], 201);
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['pembaca', 'buku']);

        return response()->json(['data' => $peminjaman]);
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'id_pembaca' => ['sometimes', 'required', 'integer', 'exists:pembaca,id_pembaca'],
            'isbn' => ['sometimes', 'required', 'string', 'max:20', 'exists:buku,isbn'],
            'tanggal_pinjam' => ['sometimes', 'required', 'date'],
            'tanggal_kembali' => ['sometimes', 'nullable', 'date'],
        ]);

        if (
            array_key_exists('tanggal_kembali', $validated)
            && ($validated['tanggal_kembali'] !== null)
            && array_key_exists('tanggal_pinjam', $validated)
        ) {
            $request->validate([
                'tanggal_kembali' => ['after_or_equal:tanggal_pinjam'],
            ]);
        }

        $peminjaman->fill($validated);
        $peminjaman->save();
        $peminjaman->load(['pembaca', 'buku']);

        return response()->json(['data' => $peminjaman]);
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return response()->json(null, 204);
    }
}
