<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $q = trim((string) $request->query('q', ''));

        $query = Penerbit::query();
        if ($q !== '') {
            $query->where('nama', 'like', '%' . $q . '%');
        }

        $paginator = $query->orderByDesc('id_penerbit')->paginate($perPage);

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
            'nama' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $penerbit = Penerbit::query()->create($validated);

        return response()->json(['data' => $penerbit], 201);
    }

    public function show(Penerbit $penerbit)
    {
        return response()->json(['data' => $penerbit]);
    }

    public function update(Request $request, Penerbit $penerbit)
    {
        $validated = $request->validate([
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'tahun_terbit' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $penerbit->fill($validated);
        $penerbit->save();

        return response()->json(['data' => $penerbit]);
    }

    public function destroy(Penerbit $penerbit)
    {
        $penerbit->delete();

        return response()->json(null, 204);
    }
}
