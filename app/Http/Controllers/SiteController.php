<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function index()
    {
        return view('site.index');
    }

    public function sobre()
    {
        return view('site.sobre');
    }

    public function produtos()
    {
        return view('site.produtos');
    }

    public function contato()
    {
        return view('site.contato');
    }

    public function avaliacao()
    {
        return view('site.avaliacao');
    }
}
