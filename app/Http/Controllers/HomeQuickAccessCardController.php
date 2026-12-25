<?php

namespace App\Http\Controllers;

use App\Models\HomeQuickAccessCard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeQuickAccessCardController extends Controller
{
    /** Display a listing of quick access cards. */
    public function index(): View
    {
        abort_unless(Gate::allows('view.home-page'), 403);

        $cards = HomeQuickAccessCard::ordered()->get();

        return view('home_quick_access_cards.index', compact('cards'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        return view('home_quick_access_cards.create');
    }

    /** Store a new quick access card. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        HomeQuickAccessCard::create($this->validated($request));

        return redirect()->route('home-quick-access-cards.index')
            ->with('success', 'Kartu akses cepat berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(HomeQuickAccessCard $homeQuickAccessCard): View
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        return view('home_quick_access_cards.edit', compact('homeQuickAccessCard'));
    }

    /** Update the quick access card. */
    public function update(Request $request, HomeQuickAccessCard $homeQuickAccessCard): RedirectResponse
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        $homeQuickAccessCard->update($this->validated($request));

        return redirect()->route('home-quick-access-cards.index')
            ->with('success', 'Kartu akses cepat berhasil diperbarui.');
    }

    /** Remove the quick access card. */
    public function destroy(HomeQuickAccessCard $homeQuickAccessCard): RedirectResponse
    {
        abort_unless(Gate::allows('delete.home-page'), 403);

        $homeQuickAccessCard->delete();

        return redirect()->route('home-quick-access-cards.index')
            ->with('success', 'Kartu akses cepat berhasil dihapus.');
    }

    /**
     * Validate a quick access card payload.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'icon' => ['nullable', 'string', 'max:100'],
            'color' => ['required', Rule::in(HomeQuickAccessCard::COLORS)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
