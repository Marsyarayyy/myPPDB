<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;

class WelcomeController extends Controller
{
    public function index()
    {
        $setting = LandingPageSetting::first();

        // PANGGIL DASHBOARD LANDING
        return view('Dashboard', compact('setting'));
    }
}
