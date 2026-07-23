<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Display the About page
     */
    public function index(): View
    {
        return view('landing.about');
    }
}
