<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // =========================================================
    // UNTUK ADMIN: Menampilkan Daftar Laporan (Tab & Search)
    // =========================================================
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tab = $request->input('tab', 'pending');

        $query = Report::with(['user', 'book']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('book', function($b) use ($search) {
                      $b->where('title', 'like', "%{$search}%");
                  });
            });
        }

        if ($tab === 'resolved') {
            $query->where('status', 'resolved');
        } else {
            $query->where('status', 'pending');
        }

        $reports = $query->latest()->paginate(10)->withQueryString();

        $pendingCount = Report::where('status', 'pending')->count();
        $resolvedCount = Report::where('status', 'resolved')->count();

        return view('admin.reports.index', compact('reports', 'pendingCount', 'resolvedCount', 'tab', 'search'));
    }

    // =========================================================
    // UNTUK SISWA: Menyimpan Laporan Baru
    // =========================================================
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'message' => 'required|string',
            'book_id' => 'nullable|exists:books,id'
        ]);

        Report::create([
            'user_id' => Auth::id(),
            'book_id' => $request->book_id,
            'type' => $request->type,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Laporan berhasil dikirim! Admin akan segera mengeceknya.');
    }

    // =========================================================
    // UNTUK ADMIN: Menandai Laporan Selesai / Batal Selesai
    // =========================================================
    public function resolve($id)
    {
        $report = Report::findOrFail($id);

        // Jika statusnya 'pending', ubah jadi 'resolved'. Jika sudah 'resolved', kembalikan ke 'pending'
        if ($report->status == 'pending') {
            $report->update(['status' => 'resolved']);
            $pesan = 'Laporan berhasil ditandai selesai.';
        } else {
            $report->update(['status' => 'pending']);
            $pesan = 'Status laporan dikembalikan ke menunggu penanganan.';
        }

        return back()->with('success', $pesan);
    }


    public function destroy($id)
{
    $report = \App\Models\Report::findOrFail($id);
    $report->delete();

    return back()->with('success', 'Laporan berhasil dihapus permanen.');
}

}
