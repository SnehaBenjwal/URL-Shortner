<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;

class UrlController
{
    /**
     * Show the homepage with all shortened URLs.
     */
    public function index()
    {
        $urls = Url::orderByDesc('created_at')->get();

        return view('index', compact('urls'));
    }

    /**
     * Create a new short URL.
     */
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        $shortCode = $this->generateUniqueCode();

        Url::create([
            'original_url' => $request->input('original_url'),
            'short_code'   => $shortCode,
        ]);

        return redirect()->route('home')->with('success', 'Short URL created successfully!');
    }

    /**
     * Redirect to the original URL and increment click count.
     */
    public function redirect(string $shortCode)
    {
        $url = Url::where('short_code', $shortCode)->firstOrFail();

        $url->increment('click_count');

        return redirect()->away($url->original_url, 302);
    }

    /**
     * Generate a unique 6-character short code.
     */
    private function generateUniqueCode(): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $length = 6;
        $max = strlen($characters) - 1;

        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[random_int(0, $max)];
            }
        } while (Url::where('short_code', $code)->exists());

        return $code;
    }
}
