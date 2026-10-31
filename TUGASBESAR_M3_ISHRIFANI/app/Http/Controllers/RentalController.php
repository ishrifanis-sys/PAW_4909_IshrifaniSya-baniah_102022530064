<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * VIEW (Daftar Data): Menampilkan seluruh data alat rental.
     */
    public function index(Request $request): View
    {
        $query = Rental::query();

        // Opsional: Pencarian berdasarkan kode atau nama alat
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_alat', 'like', "%{$search}%")
                  ->orWhere('nama_alat', 'like', "%{$search}%");
            });
        }

        // Opsional: Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $rentals = $query->latest()->paginate(10)->withQueryString();

        return view('rental.index', compact('rentals'));
    }

    /**
     * TAMBAH (Form): Menampilkan form tambah alat rental baru.
     */
    public function create(): View
    {
        return view('rental.create');
    }

    /**
     * TAMBAH (Simpan Data): Menyimpan data baru ke tabel rental.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat'    => ['required', 'string', 'max:20', 'unique:rental,kode_alat'],
            'nama_alat'    => ['required', 'string', 'max:100'],
            'kategori'     => ['required', Rule::in(['Raket', 'Bola', 'Rompi', 'Lainnya'])],
            'kondisi'      => ['required', Rule::in(['Baik', 'Cukup/Layak', 'Perlu Perbaikan', 'Rusak'])],
            'satuan_tarif' => ['required', Rule::in(['per jam', 'per sesi', 'per hari'])],
            'stok'         => ['required', 'integer', 'min:0'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        Rental::create($validated);

        return redirect()
            ->route('rental.index')
            ->with('success', 'Data alat rental berhasil ditambahkan.');
    }

    /**
     * VIEW (Detail Data): Menampilkan detail satu alat rental.
     */
    public function show(Rental $rental): View
    {
        return view('rental.show', compact('rental'));
    }

    /**
     * EDIT (Form): Menampilkan halaman form edit alat rental.
     */
    public function edit(Rental $rental): View
    {
        return view('rental.edit', compact('rental'));
    }

    /**
     * EDIT (Update Data): Memperbarui data alat rental di database.
     */
    public function update(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat'    => [
                'required',
                'string',
                'max:20',
                Rule::unique('rental', 'kode_alat')->ignore($rental->id),
            ],
            'nama_alat'    => ['required', 'string', 'max:100'],
            'kategori'     => ['required', Rule::in(['Raket', 'Bola', 'Rompi', 'Lainnya'])],
            'kondisi'      => ['required', Rule::in(['Baik', 'Cukup/Layak', 'Perlu Perbaikan', 'Rusak'])],
            'satuan_tarif' => ['required', Rule::in(['per jam', 'per sesi', 'per hari'])],
            'stok'         => ['required', 'integer', 'min:0'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        $rental->update($validated);

        return redirect()
            ->route('rental.index')
            ->with('success', 'Data alat rental berhasil diperbarui.');
    }

    /**
     * DELETE (Hapus Data): Menghapus data alat rental dari database.
     */
    public function destroy(Rental $rental): RedirectResponse
    {
        $rental->delete();

        return redirect()
            ->route('rental.index')
            ->with('success', 'Data alat rental berhasil dihapus.');
    }
}