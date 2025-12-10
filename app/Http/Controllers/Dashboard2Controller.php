<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;



class Dashboard2Controller extends Controller
{
    public function index()
    {
       $totalPendaftar = Pendaftaran::count();
        return view('admin.Dashboard', compact('totalPendaftar'));
    }

    

}
