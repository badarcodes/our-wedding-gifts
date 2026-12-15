<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the authenticated application home page.
     */
    public function index(): View
    {
        return view('dashboard');
    }
}
