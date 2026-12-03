<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Service;
use App\Models\Article;
use App\Models\Gallery;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profil    = Profile::first();
        $services  = Service::latest()->get();
        $articles  = Article::latest()->take(3)->get();
        $galleries = Gallery::latest()->take(6)->get();

        return view('home', compact('profil', 'services', 'articles', 'galleries'));
    }

    public function tentang()
    {
        $profil    = Profile::first();
        $galleries = Gallery::latest()->get();

        return view('tentang', compact('profil', 'galleries'));
    }

    public function layanan()
    {
        $profil   = Profile::first();
        $services = Service::latest()->paginate(6);

        return view('layanan', compact('profil', 'services'));
    }

    public function kontak()
    {
        $profil = Profile::first();

        return view('kontak', compact('profil'));
    }
}