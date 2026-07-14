@extends('layouts.admin_layouts')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Manajemen Kategori</h1>
        <button type="button" onclick="openModal('addCategoryModal')" class="px-4 py-2 bg-[#1e3a5f] text-white text-sm font-medium rounded-lg shadow hover:bg-[#16293f] transition-colors">
            + Tambah Kategori
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide w-16">No</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Nama Kategori</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Jumlah Event</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $index => $category)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $category->nama }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded-md">
                                {{ $category->events_count ?? $category->events->count() ?? 0 }} event
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-3">
                                <button type="button"
                                        onclick="openModal('editCategoryModal{{ $category->id }}')"
                                        class="text-amber-600 hover:underline font-medium">
                                    Edit
                                </button>

                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Event dengan kategori ini bisa terpengaruh.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit per kategori -->
                    <div id="editCategoryModal{{ $category->id }}" class="app-modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                        <div class="app-modal-box bg-white rounded-xl shadow-xl w-full max-w-md">
                            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                                    <h5 class="text-lg font-semibold text-gray-800">Edit Kategori</h5>
                                    <button type="button" onclick="closeModal('editCategoryModal{{ $category->id }}')" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                                </div>
                                <div class="px-6 py-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                                    <input type="text" name="nama" value="{{ $category->nama }}" required
                                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] text-sm">
                                </div>
                                <div class="flex justify-end gap-2 border-t border-gray-100 px-6 py-4">
                                    <button type="button" onclick="closeModal('editCategoryModal{{ $category->id }}')" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                        Batal
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-[#1e3a5f] text-white text-sm font-medium rounded-lg hover:bg-[#16293f] transition-colors">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="addCategoryModal" class="app-modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="app-modal-box bg-white rounded-xl shadow-xl w-full max-w-md">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h5 class="text-lg font-semibold text-gray-800">Tambah Kategori</h5>
                <button type="button" onclick="closeModal('addCategoryModal')" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
            </div>
            <div class="px-6 py-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Konser"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] text-sm">
                @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-gray-100 px-6 py-4">
                <button type="button" onclick="closeModal('addCategoryModal')" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#1e3a5f] text-white text-sm font-medium rounded-lg hover:bg-[#16293f] transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Klik area gelap di luar box untuk menutup modal
    document.querySelectorAll('.app-modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    @if($errors->has('nama'))
        document.addEventListener('DOMContentLoaded', function () {
            openModal('addCategoryModal');
        });
    @endif
</script>
@endsection