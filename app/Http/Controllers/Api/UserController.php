<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Penerbit;
use App\Models\Pembaca;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function publishers(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 100), 1), 200);
        $q = trim((string) $request->query('q', ''));

        $query = Penerbit::query();
        if ($q !== '') {
            $query->where('nama', 'like', '%' . $q . '%');
        }
        $paginator = $query->orderBy('nama')->paginate($perPage);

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

    public function books(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $idPenerbit = $request->query('id_penerbit');

        $query = Buku::query()->with('penerbit');

        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder
                    ->where('isbn', 'like', '%' . $q . '%')
                    ->orWhere('judul', 'like', '%' . $q . '%')
                    ->orWhere('kategori', 'like', '%' . $q . '%');
            });
        }
        if ($kategori !== '') {
            $query->where('kategori', 'like', '%' . $kategori . '%');
        }
        if ($idPenerbit !== null && $idPenerbit !== '') {
            $query->where('id_penerbit', $idPenerbit);
        }

        $paginator = $query->orderByDesc('created_at')->paginate($perPage);
        $items = $paginator->getCollection()->map(function (Buku $buku) {
            $isBorrowed = $buku->peminjaman()->whereNull('tanggal_kembali')->exists();
            $arr = $buku->toArray();
            $arr['available'] = !$isBorrowed;
            return $arr;
        });

        return response()->json([
            'data' => array_values($items->all()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function borrow(Request $request)
    {
        $validated = $request->validate([
            'isbn' => ['required', 'string', 'exists:buku,isbn'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        $user = $request->user();
        $pembaca = Pembaca::query()->where('email', $user->email)->first();
        if (!$pembaca) {
            $parts = preg_split('/\s+/', trim((string) $user->name));
            $namaDepan = $parts[0] ?? $user->name ?? 'Pengguna';
            $namaBelakang = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : null;
            $pembaca = Pembaca::query()->create([
                'nama_depan' => $namaDepan,
                'nama_belakang' => $namaBelakang,
                'email' => $user->email,
                'no_telepon' => null,
                'alamat' => null,
            ]);
        }

        $peminjaman = Peminjaman::query()->create([
            'id_pembaca' => $pembaca->id_pembaca,
            'isbn' => $validated['isbn'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
        ]);

        $peminjaman->load(['pembaca', 'buku']);

        return response()->json(['data' => $peminjaman], 201);
    }

    public function loans(Request $request)
    {
        $user = $request->user();
        $pembaca = Pembaca::query()->where('email', $user->email)->first();
        if (!$pembaca) {
            return response()->json(['data' => [], 'meta' => ['total' => 0, 'current_page' => 1, 'last_page' => 1, 'per_page' => 10]]);
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $query = Peminjaman::query()
            ->with(['buku'])
            ->where('id_pembaca', $pembaca->id_pembaca)
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id_peminjaman');

        $paginator = $query->paginate($perPage);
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
}
