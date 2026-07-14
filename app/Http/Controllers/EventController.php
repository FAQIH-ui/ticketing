<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Tiket;
use App\Http\Requests\EventFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Task 4.1: List events dengan filter, search, sort, dan pagination
     */
    public function index(Request $request)
    {
        $query = Event::with(['kategori', 'tikets']);

        // Filter berdasarkan kategori
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Pencarian berdasarkan judul atau lokasi
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // Pengurutan tanggal
        $sort = $request->get('sort', 'asc');
        $query->orderBy('tanggal_waktu', $sort);

        // Pagination 10 item per halaman
        $events = $query->paginate(10);
        $kategoris = Kategori::all();

        return view('pages.admin.events.index', compact('events', 'kategoris'));
    }

    /**
     * Task 4.2: Tampilan form tambah event
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('pages.admin.events.create', compact('kategoris'));
    }

    /**
     * Task 4.2: Menyimpan data event baru beserta tiketnya
     */
    public function store(EventFormRequest $request)
    {
        // Handle upload gambar
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('events', 'public');
        } else {
            $gambarPath = 'konser.jpg'; 
        }

        // Insert event (wajib menyertakan user_id sesuai skema migrasi)
        $event = Event::create([
            'user_id' => auth()->id(), 
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'gambar' => $gambarPath,
            'tanggal_waktu' => $request->tanggal_waktu,
        ]);

        // Insert data tiket ke tabel relasi
        if ($request->has('tikets')) {
            foreach ($request->tikets as $tiketData) {
                $event->tikets()->create([
                    'tipe' => $tiketData['tipe'], 
                    'harga' => $tiketData['harga'],
                    'stok' => $tiketData['stok'],
                ]);
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat.');
    }

    /**
     * Task 4.3: Tampilan form edit event
     */
    public function edit(Event $event)
    {
        $kategoris = Kategori::all();
        $event->load('tikets');
        $hasSales = $event->hasSales();

        return view('pages.admin.events.edit', compact('event', 'kategoris', 'hasSales'));
    }

    /**
     * Task 4.3: Memperbarui data event dan manajemen tiket
     */
    public function update(EventFormRequest $request, Event $event)
    {
        $hasSales = $event->hasSales();

        // Kunci tanggal jika sudah ada transaksi penjualan tiket
        if ($hasSales) {
            $originalDate = Carbon::parse($event->tanggal_waktu)->format('Y-m-d\TH:i');
            $inputDate = Carbon::parse($request->tanggal_waktu)->format('Y-m-d\TH:i');
            
            if ($originalDate !== $inputDate) {
                return redirect()->back()->withInput()->with('error', 'Tanggal dan waktu tidak dapat diubah karena tiket telah terjual.');
            }
        }

        // Update gambar jika mengunggah berkas baru
        if ($request->hasFile('gambar')) {
            if ($event->gambar && $event->gambar !== 'konser.jpg') {
                Storage::disk('public')->delete($event->gambar);
            }
            $gambarPath = $request->file('gambar')->store('events', 'public');
            $event->gambar = $gambarPath;
        }

        $event->update([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'gambar' => $event->gambar,
        ]);

        // Sinkronisasi data array tiket (Update, Create, & Delete)
        if ($request->has('tikets')) {
            $keepTicketIds = [];

            foreach ($request->tikets as $tiketData) {
                if (isset($tiketData['id'])) {
                    $tiket = Tiket::find($tiketData['id']);
                    if ($tiket) {
                        $tiket->update([
                            'tipe' => $tiketData['tipe'], 
                            'harga' => $tiketData['harga'],
                            'stok' => $tiketData['stok'],
                        ]);
                        $keepTicketIds[] = $tiket->id;
                    }
                } else {
                    $newTicket = $event->tikets()->create([
                        'tipe' => $tiketData['tipe'], 
                        'harga' => $tiketData['harga'],
                        'stok' => $tiketData['stok'],
                    ]);
                    $keepTicketIds[] = $newTicket->id;
                }
            }

            // Hapus tiket yang dicopot di form, hanya jika belum ada transaksi komersial
            if (!$hasSales) {
                $event->tikets()->whereNotIn('id', $keepTicketIds)->delete();
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Task 4.4: Menghapus data event
     */
    public function destroy(Event $event)
    {
        if ($event->hasSales()) {
            return redirect()->route('admin.events.index')->with('error', 'Event tidak dapat dihapus karena sudah memiliki penjualan tiket.');
        }

        if ($event->gambar && $event->gambar !== 'konser.jpg') {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Task 4.5: Detail Event (Sisi Public luar) beserta rekomendasi item sejenis
     */
    public function show(Event $event)
    {
        $event->load(['kategori', 'tikets']);

        $relatedEvents = Event::where('kategori_id', $event->kategori_id)
            ->where('id', '!=', $event->id)
            ->where('tanggal_waktu', '>', Carbon::now())
            ->take(4)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }

    /**
 * Challenge 4: Clone / Duplicate Event beserta Tiketnya
 */
    public function clone(Event $event)
    {
    // 1. Duplikasi data utama Event
    $newEvent = $event->replicate();
    
    // Ubah judul sedikit agar menandakan bahwa ini hasil kloning
    $newEvent->judul = $event->judul . ' - (Copy)';
    
    // Jika event asli dijadwalkan di masa lalu, majukan ke hari ini agar statusnya tidak langsung 'Completed'
    if (\Carbon\Carbon::parse($newEvent->tanggal_waktu)->isPast()) {
        $newEvent->tanggal_waktu = \Carbon\Carbon::now()->addDays(7); // default dimajukan 7 hari ke depan
    }
    
    // Simpan event baru ke database
    $newEvent->save();

    // 2. Duplikasi semua Tiket terkait dari event lama ke event baru
    // Kita load relasi tiket dari event asal
    $event->load('tikets');
    
    foreach ($event->tikets as $tiket) {
        $newTiket = $tiket->replicate();
        $newTiket->event_id = $newEvent->id; // Hubungkan dengan ID event yang baru dibuat
        $newTiket->save();
    }

    return redirect()->route('admin.events.index')->with('success', 'Event berhasil diduplikasi beserta tiketnya!'); 
    }
}