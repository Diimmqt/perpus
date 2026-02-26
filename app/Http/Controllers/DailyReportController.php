<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DailyReportController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        
        if ($tanggal) {
            $reports = DailyReport::whereDate('tanggal', $tanggal)->get();
        } else {
            $reports = DailyReport::all();
        }
        
        return view('daily_report.index', compact('reports', 'tanggal'));
    }

    public function getPeminjamanCount(Request $request)
    {
        $date = $request->tanggal;
        $count = Peminjaman::whereDate('tanggal_pinjam', $date)->count();
        return response()->json(['total_peminjaman' => $count]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'total_pengunjung' => 'required|numeric',
            'total_peminjaman' => 'required|numeric'
        ]);

        DailyReport::create($request->all());

        return redirect('/daily-report')->with('success','Laporan tersimpan');
    }
}
?>