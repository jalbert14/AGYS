<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phase;

class MasterController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'coordinador') abort(403, 'Acceso denegado');
        $phases = Phase::all();
        return view('master.index', compact('phases'));
    }

    public function updatePhase(Request $request, Phase $phase)
    {
        if (auth()->user()->role !== 'coordinador') abort(403);
        $request->validate(['name' => 'required', 'description' => 'required']);
        $phase->update($request->only(['name', 'description']));
        return back()->with('success', 'Fase actualizada exitosamente.');
    }
}
