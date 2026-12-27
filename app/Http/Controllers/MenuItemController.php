<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'sections' => Section::with(['menuItems' => fn ($query) => $query->orderBy('name')])
                ->orderBy('name')->get(),
        ]);
    }

    public function index(): View
    {
        return view('menuitems.index', [
            'menuItems' => MenuItem::with('section')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('menuitems.create', [
            'menuItem' => null,
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        MenuItem::create($this->validated($request));

        return redirect()->route('menuitems.index')->with('success', 'Menu item created.');
    }

    public function show(MenuItem $menuItem): View
    {
        return view('menuitems.show', ['menuItem' => $menuItem->load('section')]);
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('menuitems.edit', [
            'menuItem' => $menuItem,
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update($this->validated($request));

        return redirect()->route('menuitems.index')->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()->route('menuitems.index')->with('success', 'Menu item deleted.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'section_id' => ['required', 'integer', 'exists:sections,id'],
        ]);
    }
}
