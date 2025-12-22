<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Exports\LaporanBayarForm;
use Maatwebsite\Excel\Facades\Excel;




class FormController extends Controller
{
    // ------ FORM1 ------
    public function form1($id = null)
    {
        $pendaftaran = $id ? Pendaftaran::findOrFail($id) : null;
        return view('form1', compact('pendaftaran'));
    }
    
    public function storeForm1(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki','Perempuan'])],
            'jenjang' => 'required',
            'alamat' => 'required|string',
        ],[
            'required' => ':attribute wajib diisi',
        ], [
            'nama_lengkap'  => 'Nama lengkap',
            'tempat_lahir'  => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'jenjang'       => 'Jenjang',
            'alamat'        => 'Alamat',
        ]);

       // Jika ID dikirim → update
        if ($request->id) {
            $pendaftaran = Pendaftaran::findOrFail($request->id);
            $pendaftaran->update($data);
        } else {
            // Create baru
            $pendaftaran = Pendaftaran::create($data);

            //Default Status(diproses)
            $pendaftaran->status = 'Diproses'; // default
            
            // ------ GENERATE UNIQUE CODE ------
            // 1. Mapping jenjang ke prefix
            $prefix = strtolower(str_replace('-', '', $pendaftaran->jenjang)); 
            // TK-A => tka, SD-1 => sd1

            // 2. Tahun ajaran otomatis
            $year = date('y'); // contoh 25
            $nextYear = $year + 1;
            $periode = $year . $nextYear; // 2526

            // 3. ID dengan 3 digit
            $idFormatted = str_pad($pendaftaran->id, 3, '0', STR_PAD_LEFT);

            // 4. Gabungkan
            $uniqueCode = "{$prefix}-{$periode}-{$idFormatted}";

            // Simpan
            $pendaftaran->unique_code = $uniqueCode;
            $pendaftaran->save();
        }

        return redirect()->route('form2', $pendaftaran->id);

    }

    // ------ FORM2 ------
    public function form2($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('form2', compact('pendaftaran'));
    }

    public function storeForm2(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $data = $request->validate([
            'no_kartu_keluarga' => 'required|digits:16',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'no_tlp' => 'required|string|digits_between:10,15',
        ],[
            // 🔴 PESAN ERROR
            'required'               => ':attribute wajib diisi',
            'digits'                 => ':attribute harus :digits digit',
            'digits_between'         => ':attribute harus antara :min – :max digit',
        ], [
            // 🏷️ NAMA FIELD
            'no_kartu_keluarga' => 'Nomor Kartu Keluarga',
            'nama_ayah'        => 'Nama Ayah',
            'nama_ibu'         => 'Nama Bunda',
            'no_tlp'           => 'Nomor Telepon',
        ]);

        $pendaftaran->update($data);

        return redirect()->route('form3', $pendaftaran->id);
    }

    // ------ FORM3 (Berkas) ------
    public function form3($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('form3', compact('pendaftaran'));
    }

    public function storeForm3(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $rules = [
            'akte_kelahiran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kartu_keluarga' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'ktp_ayah'       => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'ktp_bunda'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'pas_photo'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'surat_sehat'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'surat_pindah'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];


        // 🔴 PESAN ERROR
        $messages = [
            'file'  => ':attribute harus berupa file',
            'mimes' => ':attribute harus berformat JPG, PNG, atau PDF',
            'max'   => ':attribute maksimal berukuran 2 MB',
        ];

        // 🏷️ NAMA FIELD (biar error rapi & manusiawi)
        $attributes = [
            'akte_kelahiran' => 'Akte Kelahiran',
            'kartu_keluarga' => 'Kartu Keluarga',
            'ktp_ayah'       => 'KTP Ayah',
            'ktp_bunda'      => 'KTP Bunda',
            'pas_photo'      => 'Pas Photo',
            'surat_sehat'    => 'Surat Keterangan Sehat',
            'surat_pindah'   => 'Surat Pindah Sekolah',
        ];

        // ✅ VALIDASI (LOGIC TETAP)
        $validated = $request->validate($rules, $messages, $attributes);

        $uploads = [
            'akte_kelahiran',
            'kartu_keluarga',
            'ktp_ayah',
            'ktp_bunda',
            'pas_photo',
            'surat_sehat',
            'surat_pindah'
        ];

        foreach ($uploads as $file) {
            if ($request->hasFile($file)) {
                // hapus file lama kalau ada
                if ($pendaftaran->$file) {
                    Storage::disk('public')->delete($pendaftaran->$file);
                }

                $path = $request->file($file)
                    ->store('uploads/pendaftaran_'.$pendaftaran->id, 'public');

                $pendaftaran->$file = $path;
            }
        }

        $pendaftaran->save();

        return redirect()->route('form4', $pendaftaran->id);
    }


    // ------ FORM4 (Bukti pembayaran) ------ 
    public function form4($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('form4', compact('pendaftaran'));
    }

    public function storeForm4(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $request->validate([
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pendaftaran->bukti_pembayaran) {
                Storage::disk('public')->delete($pendaftaran->bukti_pembayaran);
            }
            $path = $request->file('bukti_pembayaran')->store('pembayaran/pendaftaran_'.$pendaftaran->id, 'public');
            $pendaftaran->bukti_pembayaran = $path;
        }

        $pendaftaran->save();

        return redirect()->route('form6', $pendaftaran->id);
    }

    // ------ FORM6 (Tampil no registrasi) ------ 
    public function form6($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('form6', compact('pendaftaran'));
    }

    // ------ DATA PENDAFTAR(ADMIN) ------
    public function dataPendaftar(Request $request, $status = null)
    {
        $query = Pendaftaran::query();

        // FILTER STATUS (diproses, diterima, ditolak, semua)
        if ($status !== null && $status !== 'semua') {
            $query->where('status', ucfirst($status));
        }

        // FILTER SEARCH
        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                ->orWhere('unique_code', 'like', "%$search%");
            });
        }

        $pendaftaran = $query->orderBy('created_at', 'desc')->get();

        return view('admin.dataPendaftar', [
            'pendaftaran' => $pendaftaran,
            'status' => $status,
            'search' => $request->search,
        ]);
    }


    // ------ LIHAT DETAIL(ADMIN) ------
    public function lihatDetail($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('admin.lihatDetail', compact('pendaftaran'));
    }

    // ------ EDIT(ADMIN) ------
    public function edit($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('admin.editPendaftar', compact('pendaftaran'));
    }

    // ------ UPDATE(ADMIN) ------  
    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string',
            'jenjang' => 'required|string',
            'alamat' => 'required|string',

            'no_kartu_keluarga' => 'nullable|string|max:50',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'no_tlp' => 'nullable|string|max:15',

            'status' => 'nullable|string|in:Diproses,Diterima,Ditolak',
        ]);

        // Update data text
        $pendaftaran->update($data);

        // UPDATE FILE DOKUMEN 
        $files = [
            'akte_kelahiran','kartu_keluarga','ktp_ayah','ktp_bunda',
            'pas_photo','surat_sehat','surat_pindah','bukti_pembayaran'
        ];

        foreach ($files as $file) {
            if($request->hasFile($file)){
                // Delete old file
                if($pendaftaran->$file){
                    Storage::disk('public')->delete($pendaftaran->$file);
                }
                // Upload new file
                $path = $request->file($file)
                    ->store('uploads/pendaftaran_'.$pendaftaran->id, 'public');

                $pendaftaran->$file = $path;
            }
        }

        $pendaftaran->save();

        return redirect()->route('admin.dataPendaftar')
                        ->with('success', 'Data berhasil diperbarui!');
    }


    // ------ DELETE(ADMIN) ------  
    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        // hapus semua file terkait (optional)
        $files = [
            'akte_kelahiran','kartu_keluarga','ktp_ayah','ktp_bunda',
            'pas_photo','surat_sehat','surat_pindah','bukti_pembayaran'
        ];

        foreach ($files as $file) {
            if ($pendaftaran->$file) {
                Storage::disk('public')->delete($pendaftaran->$file);
            }
        }

        $pendaftaran->delete();

        return redirect()->route('admin.dataPendaftar')
                        ->with('success', 'Data berhasil dihapus!');
    }

    public function total()
    {
        $totalPendaftar = Pendaftaran::count();
        $totalDiterima  = Pendaftaran::where('status', 'Diterima')->count();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'totalDiterima',
        ));
    }

    public function exportLaporanBayarForm()
    {
        return Excel::download(
            new LaporanBayarForm,
            'laporan-bayar-form.xlsx'
        );
    }

    public function laporan(Request $request)
    {
        $jenis = $request->get('jenis', 'pendaftaran');
        $search = $request->search;
        $tahunAjaran = $request->tahun;

        $query = Pendaftaran::query()
            ->where('status', 'Diterima');

        // FILTER SEARCH
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                ->orWhere('unique_code', 'like', "%$search%");
            });
        }

        // FILTER TAHUN AJARAN (KHUSUS PENDAFTARAN)
        if ($jenis === 'pendaftaran' && $tahunAjaran) {
            $query->where('unique_code', 'like', "%-{$tahunAjaran}-%");
        }

        $pendaftaran = $query
            ->orderBy('jenjang')          // 🔥 urut jenjang dulu
            ->orderBy('created_at', 'desc')
            ->get();

        // LIST TAHUN AJARAN (AMAN, SELALU ADA)
        $listTahun = Pendaftaran::selectRaw("
            SUBSTRING_INDEX(SUBSTRING_INDEX(unique_code,'-',2),'-',-1) as tahun
        ")
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('admin.laporan', compact(
            'pendaftaran',
            'jenis',
            'search',
            'tahunAjaran',
            'listTahun'
        ));
    }
    public function exportLaporanPendaftaran(Request $request)
    {
        $tahunAjaran = $request->tahun;

        return Excel::download(
            new \App\Exports\LaporanPendaftaranExport($tahunAjaran),
            'laporan-pendaftaran-' . ($tahunAjaran ?? 'semua') . '.xlsx'
        );
    }

}