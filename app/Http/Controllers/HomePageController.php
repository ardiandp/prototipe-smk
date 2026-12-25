<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HomePageController extends Controller
{
    /** Show the front page settings form. */
    public function edit(): View
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        $home = HomeSetting::current();

        return view('home_pages.edit', compact('home'));
    }

    /** Update the front page settings. */
    public function update(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        $home = HomeSetting::current();

        $validated = $request->validate([
            'browser_title' => ['required', 'string', 'max:255'],
            'brand_name' => ['required', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:2000'],
            'hero_primary_label' => ['nullable', 'string', 'max:100'],
            'hero_primary_url' => ['nullable', 'string', 'max:500'],
            'hero_secondary_label' => ['nullable', 'string', 'max:100'],
            'hero_secondary_url' => ['nullable', 'string', 'max:500'],
            'hero_image_url' => ['nullable', 'string', 'max:500'],
            'hero_image_caption' => ['nullable', 'string', 'max:255'],
            'quick_access_heading' => ['nullable', 'string', 'max:255'],
            'programs_heading' => ['nullable', 'string', 'max:255'],
            'news_heading' => ['nullable', 'string', 'max:255'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
        ]);

        $home->update($validated);

        return redirect()->route('home-page.edit')
            ->with('success', 'Pengaturan halaman depan berhasil disimpan.');
    }
}
