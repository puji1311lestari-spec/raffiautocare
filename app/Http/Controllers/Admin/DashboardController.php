<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Article;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalLayanan' => Service::count(),
            'totalArtikel' => Article::count(),
            'totalGaleri'  => Gallery::count(),
        ]);
    }
}