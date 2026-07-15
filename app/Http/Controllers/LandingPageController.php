<?php

namespace App\Http\Controllers;

use App\Models\LandingSection;
use App\Models\VisitorLog;
use Carbon\Carbon;

class LandingPageController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $log = VisitorLog::firstOrCreate(['visit_date' => $today]);
        $log->increment('hits'); // Otomatis tambah 1 hits setiap halaman di-refresh/diakses

        $sections = LandingSection::all()->keyBy('section_id');

        return view('landing.landing', compact('sections'));
    }
}
