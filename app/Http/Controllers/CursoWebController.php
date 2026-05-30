<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

class CursoWebController extends Controller
{
    public function index(){

        $cursos= Curso::all();
        return view('cursos_diseno', compact('cursos'));
    }
}
