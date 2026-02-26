<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Peminjam;
use App\Models\Buku;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\DailyReport;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        
        $query = Peminjaman::with(['peminjam','buku']);
        
        if ($status && $status != 'semua') {
            $query->where('status', $status);
        }
        
        $peminjaman = $query->get();
        $peminjams  = Peminjam::all();
        $bukus      = Buku::all();

        return view('peminjaman.index', compact(
            'peminjaman',
            'peminjams',
            'bukus',
            'status'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required|exists:peminjams,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // Cek apakah stok tersedia
        if ($buku->stok <= 0) {
            return redirect('/peminjaman')->with('error', 'Stok buku habis, tidak dapat dipinjam');
        }

        Peminjaman::create([
            'peminjam_id' => $request->peminjam_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam'
        ]);

        // Kurangi stok buku
        $buku->decrement('stok');

        return redirect('/peminjaman')->with('success','Peminjaman berhasil dicatat');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::findOrFail($peminjaman->buku_id);

        // update status & tanggal kembali
        $peminjaman->update([
            'status' => 'kembali',
            'tanggal_kembali' => Carbon::today()
        ]);

        // Tambah stok buku
        $buku->increment('stok');

        return redirect('/peminjaman')->with('success', 'Buku berhasil dikembalikan');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect('/peminjaman')->with('success', 'Peminjaman berhasil dihapus');
    }
}
