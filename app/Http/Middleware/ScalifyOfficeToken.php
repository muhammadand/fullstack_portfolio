<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Header "Authorization: Bearer <SCALIFY_OFFICE_TOKEN>" (min. 32 karakter). Token kosong → API nonaktif (404). */
class ScalifyOfficeToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = trim((string) config('services.scalify_office.token'));
        if (strlen($token) < 32) {
            return response()->json(['error' => 'api_nonaktif', 'message' => 'SCALIFY_OFFICE_TOKEN belum diisi (min. 32 karakter).'], 404);
        }
        if (! hash_equals($token, (string) $request->bearerToken())) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        return $next($request);
    }
}
