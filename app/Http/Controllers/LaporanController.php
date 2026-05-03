<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidik;
use App\Models\Club;
use App\Exports\PesertaExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = PesertaDidik::with('club');
        $isAdminClub = Auth::user()?->role === 'admin_club';

        if ($isAdminClub) {
            $query->where('id_club', Auth::user()->id_club);
        }

        // Apply Filters
        if ($request->filled('id_club')) {
            $query->where('id_club', $request->id_club);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('posisi')) {
            $query->where('posisi_bermain', $request->posisi);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl_registrasi', [$request->start_date, $request->end_date]);
        }

        $pesertas = $query->latest()->paginate(25)->withQueryString();
        $clubs = $isAdminClub
            ? Club::where('id', Auth::user()->id_club)->get()
            : Club::all();

        return view('laporan.index', compact('pesertas', 'clubs'));
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->all();
        if (Auth::user()?->role === 'admin_club') {
            $filters['id_club'] = Auth::user()->id_club;
        }
        return Excel::download(new PesertaExport($filters), 'Laporan_Peserta_PBVSI_'.date('Ymd').'.xlsx');
    }

    public function exportCsv(Request $request)
    {
        $filters = $request->all();
        if (Auth::user()?->role === 'admin_club') {
            $filters['id_club'] = Auth::user()->id_club;
        }
        return Excel::download(new PesertaExport($filters), 'Laporan_Peserta_PBVSI_'.date('Ymd').'.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf(Request $request)
    {
        $query = PesertaDidik::with('club');
        if (Auth::user()?->role === 'admin_club') {
            $query->where('id_club', Auth::user()->id_club);
        }

        // Apply same filters for PDF
        if ($request->filled('id_club')) {
            $query->where('id_club', $request->id_club);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('posisi')) {
            $query->where('posisi_bermain', $request->posisi);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl_registrasi', [$request->start_date, $request->end_date]);
        }

        $pesertas = $query->get();
        
        $pdf = Pdf::loadView('laporan.pdf_template', compact('pesertas'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Peserta_PBVSI_'.date('Ymd').'.pdf');
    }
}
