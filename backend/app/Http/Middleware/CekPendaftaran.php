<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Pengaturan;
use Symfony\Component\HttpFoundation\Response;

class CekPendaftaran
{
    public function handle(Request $request, Closure $next): Response
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan || !$pengaturan->pendaftaran_dibuka) {

            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran sedang ditutup',
                'pendaftaran_dibuka' => false
            ], 403);

        }

        return $next($request);
    }
}
