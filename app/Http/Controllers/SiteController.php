<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function areas(): View
    {
        return view('pages.areas', ['pageTitle' => 'Áreas de atuação']);
    }

    public function team(): View
    {
        return view('pages.team', ['pageTitle' => 'Equipe']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
