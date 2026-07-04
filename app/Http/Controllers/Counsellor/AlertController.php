<?php

namespace App\Http\Controllers\Counsellor;

use App\Http\Controllers\Controller;
use App\Models\Alert;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::with('student')->latest('generated_at')->take(50)->get();

        return view('counsellor.alerts.index', compact('alerts'));
    }
}