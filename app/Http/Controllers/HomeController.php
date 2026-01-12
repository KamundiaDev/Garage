<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            // Services the garage offers (fixed menu)
            'services' => Service::orderBy('name')->get(),

            // Products to showcase (not full inventory chaos)
            'products' => Product::latest()->take(8)->get(),
        ]);
    }
}
