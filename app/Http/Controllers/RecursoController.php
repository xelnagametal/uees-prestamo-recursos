<?php

namespace App\Http\Controllers;

use App\Models\Recurso;

class RecursoController extends Controller
{
    public function index()
    {
        $recursos = Recurso::with('categoria')->paginate(10);

        return view('recursos.index', compact('recursos'));
    }
}
