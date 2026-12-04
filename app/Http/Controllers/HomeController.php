<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::active()
            ->with('activeOptions')
            ->get();

        return view('home', compact('services'));
    }

    public function services(): View
    {
        $services = Service::active()
            ->with('activeOptions')
            ->get();

        return view('services.index', compact('services'));
    }
}

