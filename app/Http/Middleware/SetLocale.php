<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Get the list of allowed locale codes (e.g. ['en', 'fr', 'ar']) or 'en' by default if something get failed!
        // array_keys returns the keys of the array!
        $available = array_keys(config('app.available_locales', ['en' => 'English']));

        // 1) Check for ?lang=xx in the URL (highest priority — user just clicked a language switcher)
        $locale = $request->query('lang');

        if ($locale && in_array($locale, $available)) {
            // Apply the new locale for this request
            app()->setLocale($locale);

            // Remember it in the session for subsequent requests
            $request->session()->put('locale', $locale);

        // 2) No ?lang=, but we remembered a choice earlier → restore it
        } elseif ($request->session()->has('locale')) {
            app()->setLocale($request->session()->get('locale'));
        }

        // 3) Otherwise Laravel keeps config('app.locale') (the default) — no action needed

        // Request  →  [Middleware A] → [Middleware B] → [Middleware C] → Controller
        // Response ←  [Middleware A] ← [Middleware B] ← [Middleware C] ← Controller

        // return $next($request) is the instruction: "I'm done with my work — pass the request to the next layer."

        return $next($request);
    }
}
