<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the frontend news page.
     */
    public function berita(): View
    {
        return view('frontend.pages.berita');
    }

    /**
     * Display the frontend contact page.
     */
    public function kontak(): View
    {
        return view('frontend.pages.kontak');
    }

    /**
     * Display the frontend notifications page.
     */
    public function notifikasi(): View
    {
        return view('frontend.pages.notifikasi');
    }
}
