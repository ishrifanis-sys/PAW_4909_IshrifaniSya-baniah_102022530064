<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat Rental Olahraga</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header & Tombol Tambah -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Daftar Alat Rental Olahraga
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Kelola inventaris raket, bola, rompi, dan perlengkapan sewa lainnya.
                </p>
            </div>

            <a href="{{ route('rental.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition">
                + Tambah Alat Baru
            </a>
        </div>

        <!-- Notifikasi Flash Sukses -->
        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded-lg border border-emerald-200 bg-emerald-50 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Pencarian & Filter Kategori -->
        <form action="{{ route('rental.index') }}" method="GET"
              class="mb-6 p-4 bg-white border border-slate-200 rounded-xl flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari kode alat atau nama alat..."
                       class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-slate-900">
            </div>

            <div class="sm:w-48">
                <select name="kategori"
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:border-slate-900">
                    <option value="">Semua Kategori</option>
                    @foreach (['Raket', 'Bola', 'Rompi', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition">
                    Filter
                </button>
                @if (request()->filled('search') || request()->filled('kategori'))
                    <a href="{{ route('rental.index') }}"
                       class="px-4 py-2 text-sm font-medium text-slate-700 border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel Data Rental -->
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="py-3.5 px-4">No</th>
                            <th class="py-3.5 px-4">Kode Alat</th>
                            <th class="py-3.5 px-4">Nama Alat</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Kondisi</th>
                            <th class="py-3.5 px-4">Satuan Tarif</th>
                            <th class="py-3.5 px-4 text-right">Stok</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                        @forelse ($rentals as $index => $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-4 text-slate-500">
                                    {{ $rentals->firstItem() + $index }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-slate-900">
                                    {{ $item->kode_alat }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-900">{{ $item->nama_alat }}</div>
                                    @if ($item->keterangan)
                                        <div class="text-xs text-slate-500 truncate max-w-xs">
                                            {{ $item->keterangan }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">{{ $item->kategori }}</td>
                                <td class="py-3.5 px-4">
                                    @php
                                        $warnaKondisi = match($item->kondisi) {
                                            'Baik' => 'text-emerald-700 font-semibold',
                                            'Cukup/Layak' => 'text-blue-700 font-medium',
                                            'Perlu Perbaikan' => 'text-amber-700 font-semibold',
                                            'Rusak' => 'text-red-700 font-semibold',
                                            default => 'text-slate-700',
                                        };
                                    @endphp
                                    <span class="{{ $warnaKondisi }}">
                                        {{ $item->kondisi }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">{{ $item->satuan_tarif }}</td>
                                <td class="py-3.5 px-4 text-right font-mono font-semibold text-slate-900">
                                    {{ $item->stok }}
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('rental.show', $item->id) }}"
                                           class="px-2.5 py-1.5 text-xs font-medium text-slate-700 border border-slate-200 rounded-md hover:bg-slate-100">
                                            Detail
                                        </a>
                                        <a href="{{ route('rental.edit', $item->id) }}"
                                           class="px-2.5 py-1.5 text-xs font-medium text-blue-700 border border-blue-200 rounded-md hover:bg-blue-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('rental.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama_alat }}?');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded-md hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 px-4 text-center text-slate-500">
                                    Belum ada data alat rental. Silakan klik tombol <strong>+ Tambah Alat Baru</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($rentals->hasPages())
                <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>
    </div>

</body>
</html>