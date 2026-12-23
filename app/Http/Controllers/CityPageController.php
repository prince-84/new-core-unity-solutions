<?php

namespace App\Http\Controllers;

use App\Models\CityPage;
use Illuminate\Support\Facades\Schema;

class CityPageController extends Controller
{
    /**
     * City detail page: /city/{slug} (CMS > City).
     * Public pages only; a Draft or unknown city is a 404.
     * The old /city/karachi route (name city.karachi) calls this
     * with the default slug, so existing links keep working.
     */
    public function show(string $slug = 'karachi')
    {
        if (! Schema::hasTable('city_pages')) {
            // Migration abhi server par nahi chali: Karachi exact
            // purane UI texts ke saath chalta rahe, site na toote.
            abort_unless($slug === 'karachi', 404);
            $cityPage = new CityPage(CityPage::defaultRecord('Karachi', 'karachi'));
        } else {
            $cityPage = CityPage::where('slug', $slug)
                ->where('status', 'public')
                ->firstOrFail();
        }

        return view('pages.city-detail', [
            'cityPage' => $cityPage,
            'city' => $cityPage->title,
        ]);
    }
}
