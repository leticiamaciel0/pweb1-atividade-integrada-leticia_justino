<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso; // IMPORTANTE: Linha que importa o seu Model Curso

class PaginaController extends Controller
{
    // Rota para a página Inicial (Home) - Agora buscando os dados!
    public function home()
    {
        $cursos = Curso::all(); // Vai ao banco e busca todos os cursos
        
        return view('home', compact('cursos')); // Abre a tela home levando a lista de cursos
    }

    public function sobre()
    {
        return view('sobre');
    }

    public function contato()
    {
        return view('contato');
    }
}