<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembaca;
use Illuminate\Http\Request;

class PembacaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $q = trim((string) $request->query('q', ''));

        $query = Pembaca::query();
        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder
                    ->where('nama_depan', 'like', '%' . $q . '%')
                    ->orWhere('nama_belakang', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $paginator = $query->orderByDesc('id_pembaca')->paginate($perPage);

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
            'nama_depan' => ['required', 'string', 'max:50'],
            'nama_belakang' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        $pembaca = Pembaca::query()->create($validated);

        return response()->json(['data' => $pembaca], 201);
    }

    public function show(Pembaca $pembaca)
    {
        return response()->json(['data' => $pembaca]);
    }

    public function update(Request $request, Pembaca $pembaca)
    {
        $validated = $request->validate([
            'nama_depan' => ['sometimes', 'required', 'string', 'max:50'],
            'nama_belakang' => ['sometimes', 'nullable', 'string', 'max:50'],
            'email' => ['sometimes', 'nullable', 'string', 'email', 'max:100'],
            'no_telepon' => ['sometimes', 'nullable', 'string', 'max:20'],
            'alamat' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $pembaca->fill($validated);
        $pembaca->save();

        return response()->json(['data' => $pembaca]);
    }

    public function destroy(Pembaca $pembaca)
    {
        $pembaca->delete();

        return response()->json(null, 204);
    }
}
