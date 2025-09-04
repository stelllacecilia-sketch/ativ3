<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    /**
     * Show the Missão, Chef page.
     */
    public function chef()
    {
        return view('chef');
    }

    /**
     * Show the Meu Primeiro Cartão de Visita Online page.
     */
    public function card()
    {
        return view('card');
    }

    /**
     * Show the Meu Primeiro Perfil Online page.
     */
    public function profile()
    {
        return view('profile');
    }
}
