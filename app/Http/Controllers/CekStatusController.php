<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use PDF;

class CekStatusController extends Controller
{
    // halaman input cek status
    public function index()
    {
        return view('cekStatus');
    }

    // proses cek status
    public function hasil(Request $request)
    {
        $request->validate([
            'unique_code' => 'required|string'
        ]);

        $pendaftaran = Pendaftaran::where('unique_code', $request->unique_code)->first();

        if (!$pendaftaran) {
            return back()->with('error', 'No Pendaftaran tidak ditemukan');
        }

        return view('hasil', compact('pendaftaran'));
    }

    // cetak bukti pendaftaran (PDF) → hanya jika diterima
    public function bukti($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        if ($pendaftaran->status !== 'Diterima') {
            abort(403, 'Bukti hanya dapat dicetak jika status diterima');
        }

        $pdf = PDF::loadView('bukti', compact('pendaftaran'))
                    ->setPaper('A4', 'portrait');

        return $pdf->download('Bukti-Pendaftaran-'.$pendaftaran->unique_code.'.pdf');
    }
}
