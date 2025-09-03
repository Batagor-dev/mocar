<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        auth()->logout();
        // arahkan ke login setelah register
        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil, silakan login.')
            ->with('info', 'Jangan lupa verifikasi email kamu!');
    }
}
