<?php

namespace App\Http\Controllers;

use App\Models\HomeLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeLinkController extends Controller
{
    /** Display a listing of footer and social links. */
    public function index(): View
    {
        abort_unless(Gate::allows('view.home-page'), 403);

        $links = HomeLink::query()->orderBy('type')->ordered()->get();

        return view('home_links.index', compact('links'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        return view('home_links.create');
    }

    /** Store a new link. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        HomeLink::create($this->validated($request));

        return redirect()->route('home-links.index')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(HomeLink $homeLink): View
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        return view('home_links.edit', compact('homeLink'));
    }

    /** Update the link. */
    public function update(Request $request, HomeLink $homeLink): RedirectResponse
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        $homeLink->update($this->validated($request));

        return redirect()->route('home-links.index')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    /** Remove the link. */
    public function destroy(HomeLink $homeLink): RedirectResponse
    {
        abort_unless(Gate::allows('delete.home-page'), 403);

        $homeLink->delete();

        return redirect()->route('home-links.index')
            ->with('success', 'Tautan berhasil dihapus.');
    }

    /**
     * Validate a link payload.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(HomeLink::TYPES)],
            'label' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
