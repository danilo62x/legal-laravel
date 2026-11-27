<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppCaseController extends Controller
{
    public function cases(): View
    {
        return view('pages.app.cases', ['pageTitle' => 'Processos']);
    }

    public function deadlines(): View
    {
        return view('pages.app.deadlines', ['pageTitle' => 'Prazos']);
    }

    public function hearings(): View
    {
        return view('pages.app.hearings', ['pageTitle' => 'Audiências']);
    }

    public function clients(): View
    {
        return view('pages.app.clients', ['pageTitle' => 'Clientes']);
    }

    public function finance(): View
    {
        return view('pages.app.finance', ['pageTitle' => 'Financeiro']);
    }
}
