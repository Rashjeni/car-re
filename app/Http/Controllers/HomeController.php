<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Tour;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredVehicles = Vehicle::take(3)->get();
        return view('home', compact('featuredVehicles'));
    }

    public function vehicles()
    {
        $vehicles = Vehicle::all();
        return view('vehicles', compact('vehicles'));
    }

    public function tours()
    {
        $tours = Tour::all();
        return view('tours', compact('tours'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
