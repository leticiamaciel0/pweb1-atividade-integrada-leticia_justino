<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    // Rota para a página Inicial (Home)
    public function home()
    {
        return view('home');
    }

    // Rota para a página Sobre
    public function sobre()
    {
        return view('sobre');
    }

    // Rota para a página de Contato ou Funcionalidades
    public function contato()
    {
        return view('contato');
    }
}