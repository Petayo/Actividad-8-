<?php

namespace App\Http\Controllers;

use App\Models\Universe;
use Illuminate\Http\Request;

class UniverseController extends Controller
{
    public function index()
    {
        $universes = Universe::all();
        return view('Universos.index', compact('universes'));
    }

    public function create()
    {
        return view('Universos.create');
    }

    public function store(Request $request)
    {
        Universe::create($request->all());
        return redirect()->route('universes.index');
    }
}