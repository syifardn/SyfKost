<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\RedirectResponse;

class CityController extends Controller
{
    /**
     * Show boarding houses for a city (redirect to find with city filter)
     */
    public function show(string $slug): RedirectResponse
    {
        $city = City::where('slug', $slug)->first();

        if (! $city) {
            abort(404);
        }

        // Redirect to find-kos route with city slug as query param
        return redirect()->route('find-kos', ['city' => $slug]);
    }
}
