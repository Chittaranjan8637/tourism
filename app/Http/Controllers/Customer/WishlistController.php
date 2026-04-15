<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $wishlists = Wishlist::with('tourPackage')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('customer.wishlist', compact('wishlists'));
    }

    public function store(Request $request, TourPackage $tourPackage)
    {
        Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'tour_package_id' => $tourPackage->id,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Package added to wishlist successfully.');
    }

    public function destroy(Request $request, Wishlist $wishlist)
    {
        if ($wishlist->user_id !== $request->user()->id) {
            abort(403);
        }

        $wishlist->delete();

        return redirect()
            ->back()
            ->with('success', 'Package removed from wishlist successfully.');
    }
}