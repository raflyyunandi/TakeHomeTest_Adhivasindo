<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $q = trim((string) $request->query('q', ''));

        $query = Buku::query()->with('penerbit');

        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder
                    ->where('isbn', 'like', '%' . $q . '%')
                    ->orWhere('judul', 'like', '%' . $q . '%')
                    ->orWhere('kategori', 'like', '%' . $q . '%');
            });
        }

        $paginator = $query->orderByDesc('created_at')->paginate($perPage);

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
            'isbn' => ['required', 'string', 'max:20', 'unique:buku,isbn'],
            'judul' => ['required', 'string', 'max:200'],
            'edisi' => ['nullable', 'string', 'max:50'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'id_penerbit' => ['nullable', 'integer', 'exists:penerbit,id_penerbit'],
        ]);

        $buku = Buku::query()->create($validated);
        $buku->load('penerbit');

        return response()->json(['data' => $buku], 201);
    }

    public function show(Buku $buku)
    {
        $buku->load('penerbit');

        return response()->json(['data' => $buku]);
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => ['sometimes', 'required', 'string', 'max:200'],
            'edisi' => ['sometimes', 'nullable', 'string', 'max:50'],
            'kategori' => ['sometimes', 'nullable', 'string', 'max:50'],
            'harga' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'id_penerbit' => ['sometimes', 'nullable', 'integer', 'exists:penerbit,id_penerbit'],
        ]);

        $buku->fill($validated);
        $buku->save();
        $buku->load('penerbit');

        return response()->json(['data' => $buku]);
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return response()->json(null, 204);
    }
}
