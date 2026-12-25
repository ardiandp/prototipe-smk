<?php

namespace App\Http\Controllers;

use App\Models\HomeNews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeNewsController extends Controller
{
    /** Display a listing of news items. */
    public function index(): View
    {
        abort_unless(Gate::allows('view.home-page'), 403);

        $newsItems = HomeNews::ordered()->get();

        return view('home_news.index', compact('newsItems'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        return view('home_news.create');
    }

    /** Store a new news item. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        HomeNews::create($this->validated($request));

        return redirect()->route('home-news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(HomeNews $homeNews): View
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        return view('home_news.edit', compact('homeNews'));
    }

    /** Update the news item. */
    public function update(Request $request, HomeNews $homeNews): RedirectResponse
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        $homeNews->update($this->validated($request));

        return redirect()->route('home-news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /** Remove the news item. */
    public function destroy(HomeNews $homeNews): RedirectResponse
    {
        abort_unless(Gate::allows('delete.home-page'), 403);

        $homeNews->delete();

        return redirect()->route('home-news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Validate a news item payload.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'badge_label' => ['nullable', 'string', 'max:50'],
            'badge_color' => ['required', Rule::in(HomeNews::COLORS)],
            'icon' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:500'],
            'published_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
