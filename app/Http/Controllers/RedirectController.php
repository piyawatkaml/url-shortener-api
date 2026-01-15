<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;

class RedirectController extends Controller
{
    public function redirect(string $code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->first();

        if (! $shortUrl) {
            abort(404);
        }

        return redirect()->away($shortUrl->original_url);
    }
}
