<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Http\Requests\MesaRequest;
use App\Http\Requests\UpdateMesaRequest;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::all();
        return view('mesa.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesa.create');
    }

    public function store(MesaRequest $request)
    {
        Mesa::create($request->validated());

        return redirect()->route('mesas.index')->with('success', 'Mesa registrada correctamente.');
    }

    public function edit($id)
    {
        $mesa = Mesa::findOrFail($id);
        return view('mesa.edit', compact('mesa'));
    }

    public function update(UpdateMesaRequest $request, $id)
    {
        $mesa = Mesa::findOrFail($id);
        $mesa->update($request->validated());

        return redirect()->route('mesas.index')->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy($id)
    {
        $mesa = Mesa::findOrFail($id);
        $mesa->delete();

        return redirect()->route('mesas.index')->with('success', 'Mesa eliminada correctamente.');
    }
}
