@extends('layouts.admin_layouts')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-gray-900">
            &larr; Kembali ke Index
        </a>
    </div>

    @if($hasSales)
        <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-400 text-amber-800 rounded-r-lg shadow-sm">
            <p class="font-semibold text-sm">Peringatan:</p>
            <p class="text-xs">Event ini sudah memiliki penjualan tiket. Field waktu pelaksanaan dan penghapusan tiket lama tidak dapat diubah.</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Event: {{ $event->judul }}</h2>

        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Judul Event</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul" value="{{ old('judul', $event->judul) }}" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full">
                    @error('judul') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Kategori</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full">
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $event->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Lokasi</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full">
                    @error('lokasi') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Tanggal & Waktu</span>
                        <span class="text-red-500">*</span>
                        @if($hasSales) <span class="text-xs text-amber-600 block">(Read-only karena sudah ada penjualan)</span> @endif
                    </label>
                    <input type="datetime-local" name="tanggal_waktu" value="{{ old('tanggal_waktu', \Carbon\Carbon::parse($event->tanggal_waktu)->format('Y-m-d\TH:i')) }}" required {{ $hasSales ? 'readonly' : '' }} class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] {{ $hasSales ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    @error('tanggal_waktu') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Gambar</span>
                        <span class="text-xs text-gray-500">(Kosongkan jika tidak ingin mengubah gambar)</span>
                    </label>
                    <input type="file" id="gambarInput" name="gambar" accept="image/*" class="border border-gray-300 rounded-lg shadow-sm w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-[#1e3a5f] hover:file:bg-slate-200">
                    @error('gambar') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror

                    <div class="mt-2 flex gap-4">
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Gambar Sekarang:</span>
                            <img src="{{ $event->image_url }}" alt="Current" class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                        </div>
                        <div id="previewContainer" class="hidden">
                            <span class="text-xs text-gray-500 block mb-1">Preview Baru:</span>
                            <img id="imagePreview" src="#" alt="Preview" class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                        </div>
                    </div>
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Deskripsi</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi" rows="4" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="border-t pt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Manajemen Tiket</h3>
                    <button type="button" id="addTicketBtn" class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-sm hover:bg-emerald-700 transition-colors">
                        + Tambah Tiket Baru
                    </button>
                </div>

                <div id="ticketContainer" class="space-y-4">
                    @foreach($event->tikets as $index => $tiket)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 relative ticket-card shadow-sm" data-index="{{ $index }}">
                            <input type="hidden" name="tikets[{{ $index }}][id]" value="{{ $tiket->id }}">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="font-medium text-sm text-gray-700">Tiket #{{ $index + 1 }}</h4>
                                @if($hasSales)
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-800 text-xs font-semibold rounded">Sudah Terjual / Terkunci</span>
                                @else
                                    <button type="button" class="text-xs text-red-600 hover:text-red-900 font-semibold remove-ticket-btn">Hapus</button>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-gray-600">Tipe Tiket</label>
                                    <select name="tikets[{{ $index }}][tipe]" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full text-sm">
                                        <option value="reguler" {{ $tiket->tipe == 'reguler' ? 'selected' : '' }}>Reguler</option>
                                        <option value="premium" {{ $tiket->tipe == 'premium' ? 'selected' : '' }}>Premium</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-gray-600">Harga</label>
                                    <input type="number" name="tikets[{{ $index }}][harga]" value="{{ $tiket->harga }}" min="0" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full text-sm">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-gray-600">Stok</label>
                                    <input type="number" name="tikets[{{ $index }}][stok]" value="{{ $tiket->stok }}" min="0" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full text-sm">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t flex justify-end">
                <button type="submit" class="px-6 py-2 bg-[#1e3a5f] text-white rounded-lg shadow hover:bg-[#16293f] transition-colors">Update Event</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('gambarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('imagePreview').setAttribute('src', event.target.result);
                document.getElementById('previewContainer').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    let ticketIndex = {{ $event->tikets->count() }};
    const container = document.getElementById('ticketContainer');

    document.getElementById('addTicketBtn').addEventListener('click', function() {
        const cardHtml = `
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 relative ticket-card shadow-sm" data-index="${ticketIndex}">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="font-medium text-sm text-gray-700">Tiket #${ticketIndex + 1} (Baru)</h4>
                    <button type="button" class="text-xs text-red-600 hover:text-red-900 font-semibold remove-ticket-btn">Hapus</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="block text-xs font-medium text-gray-600">Tipe Tiket *</label>
                        <select name="tikets[${ticketIndex}][tipe]" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full text-sm">
                            <option value="reguler">Reguler</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-medium text-gray-600">Harga *</label>
                        <input type="number" name="tikets[${ticketIndex}][harga]" min="0" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full text-sm">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-medium text-gray-600">Stok *</label>
                        <input type="number" name="tikets[${ticketIndex}][stok]" min="0" required class="border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] w-full text-sm">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', cardHtml);
        ticketIndex++;
    });

    container.addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-ticket-btn')) {
            e.target.closest('.ticket-card').remove();
        }
    });
</script>
@endsection