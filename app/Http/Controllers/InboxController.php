<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $inboxes = Inbox::with('operators')->orderBy('name')->paginate(20);
        return view('inboxes.index', compact('inboxes'));
    }

    public function create()
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $operators = Contact::where('is_operator', true)->get();
        return view('inboxes.create', compact('operators'));
    }

    public function store(Request $request)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|unique:inboxes',
            'description' => 'nullable',
            'is_active' => 'boolean',
            'operators' => 'array',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $inbox = Inbox::create($validated);

        if (isset($validated['operators'])) {
            $inbox->operators()->sync($validated['operators']);
        }

        return redirect()->route('inboxes.index')->with('success', 'Inbox criada com sucesso!');
    }

    public function show(Inbox $inbox)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $inbox->load(['operators', 'tickets']);
        return view('inboxes.show', compact('inbox'));
    }

    public function edit(Inbox $inbox)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $operators = Contact::where('is_operator', true)->get();
        return view('inboxes.edit', compact('inbox', 'operators'));
    }

    public function update(Request $request, Inbox $inbox)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|unique:inboxes,name,' . $inbox->id,
            'description' => 'nullable',
            'is_active' => 'boolean',
            'operators' => 'array',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $inbox->update($validated);

        if (isset($validated['operators'])) {
            $inbox->operators()->sync($validated['operators']);
        }

        return redirect()->route('inboxes.index')->with('success', 'Inbox atualizada com sucesso!');
    }

    public function destroy(Inbox $inbox)
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403);
        }
        $inbox->delete();
        return redirect()->route('inboxes.index')->with('success', 'Inbox removida com sucesso!');
    }
}
