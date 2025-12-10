<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LandingPageSetting;

class DaftarUlangController extends Controller
{
    public function index()
    {
        return view('daftarUlang'); 
    }

    public function form5()
    {
        return view('form5');
    }

    public function daftarUlang()
    {
        return view('admin.daftarUlang');
    }
}
