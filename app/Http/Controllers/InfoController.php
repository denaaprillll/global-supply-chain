<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InfoController extends Controller
{
    /**
     * Show data sources page
     */
    public function dataSources()
    {
        return view('info.data-sources');
    }

    /**
     * Show API documentation page
     */
    public function apiDocs()
    {
        return view('info.api-docs');
    }
}