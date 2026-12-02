<?php

namespace App\Http\Controllers;

class LicenseResetController extends Controller
{
    public function show()
    {
        return view('licence.reinitialiser');
    }
}