<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get filter period (default: 7 days)
        $period = $request->get('period', '7');
        $days = match($period) {
            '30' => 30,
            '90' => 90,
            default => 7
        };

        $totalBuku = Buku::count();
        $totalPeminjam = Peminjam::count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalReport = DailyReport::count();

        // Get latest 5 books for table
        $latestBooks = Buku::orderBy('id', 'desc')->take(5)->get();

        // Get popular books (most borrowed)
        $popularBooks = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->take(4)
            ->get();

        // Get daily statistics for chart based on selected period
        $startDate = Carbon::now()->subDays($days - 1);
        $dailyStats = DailyReport::where('tanggal', '>=', $startDate)
            ->orderBy('tanggal', 'asc')
            ->get();

        // If no data for selected period, generate dummy data
        if ($dailyStats->isEmpty()) {
            $dailyStats = $this->generateDummyStats($days);
        }

        return view('dashboard', compact(
            'totalBuku',
            'totalPeminjam',
            'totalPeminjaman',
            'peminjamanDipinjam',
            'totalReport',
            'latestBooks',
            'popularBooks',
            'dailyStats',
            'period'
        ));
    }

    // Generate dummy statistics for demo purposes
    private function generateDummyStats($days)
    {
        $stats = collect();
        $baseDate = Carbon::now();

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = $baseDate->copy()->subDays($i);
            
            // Random data for demonstration
            $pengunjung = rand(5, 30);
            $peminjaman = rand(1, 15);

            $stats->push((object)[
                'tanggal' => $date->format('Y-m-d'),
                'total_pengunjung' => $pengunjung,
                'total_peminjaman' => $peminjaman,
                'catatan' => 'Data dummy'
            ]);
        }

        return $stats;
    }

    // API endpoint for AJAX filter
    public function getStats(Request $request)
    {
        $period = $request->get('period', '7');
        $days = match($period) {
            '30' => 30,
            '90' => 90,
            default => 7
        };

        $startDate = Carbon::now()->subDays($days - 1);
        $dailyStats = DailyReport::where('tanggal', '>=', $startDate)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Generate dummy data if no real data
        if ($dailyStats->isEmpty()) {
            $dailyStats = $this->generateDummyStats($days);
        }

        return response()->json([
            'labels' => $dailyStats->map(fn($s) => \Carbon\Carbon::parse($s->tanggal)->format('d M')),
            'pengunjung' => $dailyStats->pluck('total_pengunjung'),
            'peminjaman' => $dailyStats->pluck('total_peminjaman')
        ]);
    }

    // Get notifications data
    public function getNotifications()
    {
        $notifications = [];

        // Low stock books (stok <= 2)
        $lowStockBooks = Buku::where('stok', '<=', 2)->where('stok', '>', 0)->get();
        foreach ($lowStockBooks as $book) {
            $notifications[] = [
                'type' => 'warning',
                'title' => 'Stok Rendah',
                'message' => 'Buku "' . $book->judul . '" hanya tersisa ' . $book->stok . ' buah',
                'icon' => '📚'
            ];
        }

        // Out of stock books
        $outOfStockBooks = Buku::where('stok', 0)->get();
        foreach ($outOfStockBooks as $book) {
            $notifications[] = [
                'type' => 'danger',
                'title' => 'Stok Habis',
                'message' => 'Buku "' . $book->judul . '" sudah habis',
                'icon' => '⚠️'
            ];
        }

        // Currently borrowed books
        $borrowedCount = Peminjaman::where('status', 'dipinjam')->count();
        if ($borrowedCount > 0) {
            $notifications[] = [
                'type' => 'info',
                'title' => 'Buku Dipinjam',
                'message' => 'Saat ini ada ' . $borrowedCount . ' buku yang sedang dipinjam',
                'icon' => '📖'
            ];
        }

        // Recent peminjaman (last 3)
        $recentPeminjaman = Peminjaman::with(['peminjam', 'buku'])
            ->where('status', 'dipinjam')
            ->latest()
            ->take(3)
            ->get();

        foreach ($recentPeminjaman as $p) {
            $notifications[] = [
                'type' => 'success',
                'title' => 'Peminjaman Baru',
                'message' => $p->peminjam->nama . ' meminjam "' . $p->buku->judul . '"',
                'icon' => '➕'
            ];
        }

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => count($notifications)
        ]);
    }
}
