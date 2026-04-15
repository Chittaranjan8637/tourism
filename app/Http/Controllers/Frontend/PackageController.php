<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::query()
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('frontend.packages.index', compact('packages'));
    }

    public function show(TourPackage $tourPackage)
    {
        return view('frontend.packages.show', compact('tourPackage'));
    }
}