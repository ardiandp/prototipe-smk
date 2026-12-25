<?php

namespace App\Http\Controllers;

use App\Models\HomeProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HomeProgramController extends Controller
{
    /** Display a listing of programs. */
    public function index(): View
    {
        abort_unless(Gate::allows('view.home-page'), 403);

        $programs = HomeProgram::ordered()->get();

        return view('home_programs.index', compact('programs'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        return view('home_programs.create');
    }

    /** Store a new program. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.home-page'), 403);

        HomeProgram::create($this->validated($request));

        return redirect()->route('home-programs.index')
            ->with('success', 'Program keahlian berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(HomeProgram $homeProgram): View
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        return view('home_programs.edit', compact('homeProgram'));
    }

    /** Update the program. */
    public function update(Request $request, HomeProgram $homeProgram): RedirectResponse
    {
        abort_unless(Gate::allows('update.home-page'), 403);

        $homeProgram->update($this->validated($request));

        return redirect()->route('home-programs.index')
            ->with('success', 'Program keahlian berhasil diperbarui.');
    }

    /** Remove the program. */
    public function destroy(HomeProgram $homeProgram): RedirectResponse
    {
        abort_unless(Gate::allows('delete.home-page'), 403);

        $homeProgram->delete();

        return redirect()->route('home-programs.index')
            ->with('success', 'Program keahlian berhasil dihapus.');
    }

    /**
     * Validate a program payload.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'icon' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
