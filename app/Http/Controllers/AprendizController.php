<?php

// app/Http/Controllers/AprendizController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aprendiz;
use App\Http\Requests\StoreUpdateAprendizRequest;

class AprendizController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $aprendices = Aprendiz::when($search, function ($query, $search) {
                return $query->where('nombre', 'like', "%{$search}%")
                             ->orWhere('documento', 'like', "%{$search}%")
                             ->orWhere('correo', 'like', "%{$search}%");
            })
            ->oldest()
            ->paginate(10)
            ->withQueryString();

        return view('aprendices.index', compact('aprendices', 'search'));
    }

    public function create()
    {
        $aprendiz = new Aprendiz();
        return view('aprendices.create', compact('aprendiz'));
    }

    public function store(StoreUpdateAprendizRequest $request)
    {
        Aprendiz::create($request->validated());

        return redirect()
            ->route('aprendices.index')
            ->with('ok', 'Aprendiz guardado con éxito');
    }

    public function show(string $id)
    {
        abort(404);
    }

    public function edit(Aprendiz $aprendiz)
    {
        return view('aprendices.edit', compact('aprendiz'));
    }

    public function update(StoreUpdateAprendizRequest $request, Aprendiz $aprendiz)
    {
        $aprendiz->update($request->validated());

        return redirect()
            ->route('aprendices.index')
            ->with('ok', 'Aprendiz actualizado correctamente');
    }

    public function destroy(Aprendiz $aprendiz)
    {
        $aprendiz->delete();

        return redirect()
            ->route('aprendices.index')
            ->with('ok', 'Aprendiz eliminado correctamente');
    }
}