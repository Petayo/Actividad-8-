<?php

namespace App\Http\Controllers;

use App\Models\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    public function index()
    {
        $superheroes = Superhero::all();
        return view('Superheroes.index', compact('superheroes'));
    }

    public function create()
    {
        return view('Superheroes.create');
    }

    public function store(Request $request)
    {
        Superhero::create($request->all());
        return redirect()->route('superheroes.index');
    }
}