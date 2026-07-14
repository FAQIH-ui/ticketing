@extends('layouts.admin_layouts')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Manajemen Event</h1>
        <a href="{{ route('admin.events.create') }}" class="px-4 py-2 bg-[#1e3a5f] text-white text-sm font-medium rounded-lg shadow hover:bg-[#16293f] transition-colors">
            + Tambah Event
        </a>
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

    <form action="{{ route('admin.events.index') }}" method="GET" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul/lokasi..." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="kategori_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] text-sm">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan Tanggal</label>
            <select name="sort" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f] text-sm">
                <option value="asc" {{ request('sort', 'asc') == 'asc' ? 'selected' : '' }}>Terdekat (Ascending)</option>
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Terjauh (Descending)</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-[#1e3a5f] text-white text-sm font-medium rounded-lg hover:bg-[#16293f] transition-colors">Filter</button>
            <a href="{{ route('admin.events.index') }}" class="flex-1 text-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Gambar</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Judul</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Kategori</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Tanggal</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Lokasi</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide">Status</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-xs tracking-wide text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($events as $event)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <img src="{{ $event->image_url }}" alt="Thumbnail" class="w-16 h-16 object-cover rounded-lg border border-gray-100">
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $event->judul }}</td>
                        <td class="px-6 py-4 text-gray-600">
                            <span class="px-2 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded-md">{{ $event->kategori->nama ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($event->tanggal_waktu)->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $event->lokasi }}</td>
                        <td class="px-6 py-4">
                            @if($event->status === 'Upcoming')
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-sky-100 text-sky-700">Upcoming</span>
                            @elseif($event->status === 'Ongoing')
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-100 text-amber-700">Ongoing</span>
                            @else
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-600">Completed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('events.show', $event->id) }}" target="_blank" class="text-[#1e3a5f] hover:underline font-medium">View</a>
                                <a href="{{ route('admin.events.edit', $event->id) }}" class="text-amber-600 hover:underline font-medium">Edit</a>

                                <form action="{{ route('admin.events.clone', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menduplikasi event ini beserta tiketnya?')">
                                    @csrf
                                    <button type="submit" class="text-emerald-600 hover:underline font-medium">Clone</button>
                                </form>

                                <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-500">Tidak ada data event ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $events->appends(request()->except('page'))->links() }}
    </div>
</div>
@endsection