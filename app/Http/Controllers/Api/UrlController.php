<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UrlController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = ShortUrl::with('user')->latest();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        return $query->get()->map(function ($url) use ($user) {
            return [
                'id' => $url->id,
                'original_url' => $url->original_url,
                'short_code' => $url->short_code,
                'short_url' => url('/s/' . $url->short_code),
                'created_at' => $url->created_at,
                'user' => $user->role === 'admin'
                    ? [
                        'id' => $url->user?->id,
                        'email' => $url->user?->email,
                      ]
                    : null,
            ];
        });
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url',
        ]);

        $short = ShortUrl::create([
            'user_id' => $request->user()->id,
            'original_url' => $request->original_url,
            'short_code' => \Str::random(6),
        ]);

        return response()->json([
            'id' => $short->id,
            'original_url' => $short->original_url,
            'short_code' => $short->short_code,
            'short_url' => url('/s/' . $short->short_code),
            'created_at' => $short->created_at,
        ], 201);
    }
}
