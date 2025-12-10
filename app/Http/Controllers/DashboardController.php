<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LandingPageSetting;


class DashboardController extends Controller
{
    public function index()
    {
       $setting = LandingPageSetting::first(); // ambil data setting
       return view('dashboard', compact('setting'));
    }

    public function edit()
    {
        $setting = LandingPageSetting::first() ?? new LandingPageSetting();
        return view('admin.dataMaster', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pendaftaran_dibuka_dari' => 'required|date',
            'pendaftaran_dibuka_sampai' => 'required|date|after_or_equal:pendaftaran_dibuka_dari',
            'syarat_pendaftaran' => 'required|array|min:1',
            'syarat_pendaftaran.*' => 'required|string|max:1000',
        ]);

        $setting = LandingPageSetting::first();
        
         // Jika belum ada record → buat baru
        if (!$setting) {
            $setting = new LandingPageSetting();
        }

        $setting->judul = $request->judul;
        $setting->deskripsi = $request->deskripsi;
        $setting->pendaftaran_dibuka_dari = $request->pendaftaran_dibuka_dari;
        $setting->pendaftaran_dibuka_sampai = $request->pendaftaran_dibuka_sampai;
        // Pastikan syarat disimpan sebagai array (casting model sudah handle JSON)
        $syarat = $request->input('syarat_pendaftaran', []);
        // filter item kosong
        $syarat = array_values(array_filter($syarat, fn($v) => $v !== null && trim($v) !== ''));
        $setting->syarat_pendaftaran = $syarat;
        
        $setting->save();

        return back()->with('success', 'Landing Page berhasil diperbarui');
    }
    
}
