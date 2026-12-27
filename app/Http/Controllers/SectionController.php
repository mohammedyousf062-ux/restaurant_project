<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function index(): View
    {
        return view('sections.index', ['sections' => Section::withCount('menuItems')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('sections.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Section::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]));

        return redirect()->route('sections.index')->with('success', 'Section created.');
    }

    public function show(Section $section): View
    {
        return view('sections.show', [
            'section' => $section->load(['menuItems' => fn ($query) => $query->orderBy('name')]),
        ]);
    }

    public function edit(Section $section): View
    {
        return view('sections.edit', ['section' => $section]);
    }

    public function update(Request $request, Section $section): RedirectResponse
    {
        $section->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]));

        return redirect()->route('sections.index')->with('success', 'Section updated.');
    }

    public function destroy(Section $section): RedirectResponse
    {
        if ($section->menuItems()->exists()) {
            return redirect()->route('sections.index')
                ->with('error', 'This section still has menu items and cannot be deleted.');
        }

        $section->delete();

        return redirect()->route('sections.index')->with('success', 'Section deleted.');
    }
}
