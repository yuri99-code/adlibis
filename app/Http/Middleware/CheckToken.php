<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckToken {
    public function handle( Request $request, Closure $next ): Response {
        if ( ! $request->user() || ! $request->user()->currentAccessToken() ) {
            return response()->json( [
                'message' => 'Unauthorized'
            ], Response::HTTP_UNAUTHORIZED );
        }

        return $next( $request );
    }
}
