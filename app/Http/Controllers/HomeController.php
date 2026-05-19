<?php

namespace App\Http\Controllers;

use App\Models\HomeSlide;
use App\Support\PopularMaterials;

class HomeController extends Controller
{
    public function index()
    {
        $homeSlides = HomeSlide::orderedForHome();
        $popularMaterials = PopularMaterials::top(5);

        return view('welcome', compact('homeSlides', 'popularMaterials'));
    }
}
