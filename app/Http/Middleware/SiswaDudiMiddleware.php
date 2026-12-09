<?php

namespace App\Http\Middleware;

use App\Models\userModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiswaDudiMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = userModel::query()
            ->with('siswa.pendaftaran.dudi')
            ->findOrFail($request->session()->get('auth_id'));

        if ($user->siswa?->pendaftaran?->dudi === null) {
            return redirect()
                ->route('userSiswa.dashboard')
                ->with('warning', 'Anda tidak memiliki DUDI.');
        }

        return $next($request);
    }
}
