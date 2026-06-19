<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntityController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403, 'Acesso não autorizado.');
        }
        $entities = Entity::with('contacts')->orderBy('name')->paginate(20);
        return view('entities.index', compact('entities'));
    }

    public function create()
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        return view('entities.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }

        $validated = $request->validate([
            'nif' => 'required|unique:entities',
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'mobile' => 'nullable',
            'website' => 'nullable|url',
            'internal_notes' => 'nullable',
        ]);

        Entity::create($validated);
        return redirect()->route('entities.index')->with('success', 'Entidade criada com sucesso!');
    }

    public function show(Entity $entity)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $entity->load('contacts', 'tickets');
        return view('entities.show', compact('entity'));
    }

    public function edit(Entity $entity)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        return view('entities.edit', compact('entity'));
    }

    public function update(Request $request, Entity $entity)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }

        $validated = $request->validate([
            'nif' => 'required|unique:entities,nif,' . $entity->id,
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'mobile' => 'nullable',
            'website' => 'nullable|url',
            'internal_notes' => 'nullable',
        ]);

        $entity->update($validated);
        return redirect()->route('entities.index')->with('success', 'Entidade atualizada com sucesso!');
    }

    public function destroy(Entity $entity)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $entity->delete();
        return redirect()->route('entities.index')->with('success', 'Entidade removida com sucesso!');
    }
}
