<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    /**
     * Display user's watchlist
     */
    public function index()
    {
        $user = auth()->user();
        $watchlists = \App\Models\Watchlist::where('user_id', $user->id)
            ->with(['country.latestEconomy'])
            ->get();
            
        return view('user.watchlist.index', compact('watchlists'));
    }

    /**
     * Toggle country in watchlist
     */
    public function toggle(Request $request, $country_id)
    {
        $user = auth()->user();
        $exists = \App\Models\Watchlist::where('user_id', $user->id)
            ->where('country_id', $country_id)
            ->first();
        
        if ($exists) {
            $exists->delete();
            return back()->with('success', 'Removed from watchlist.');
        } else {
            \App\Models\Watchlist::create([
                'user_id' => $user->id,
                'country_id' => $country_id
            ]);
            return back()->with('success', 'Added to watchlist.');
        }
    }
}
