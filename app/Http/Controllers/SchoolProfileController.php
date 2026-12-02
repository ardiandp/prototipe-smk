<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolProfileController extends Controller
{
    /** Display the school profile. */
    public function show(): View
    {
        abort_unless(Gate::allows('view.school-profile'), 403);

        $profile = SchoolProfile::current();

        return view('school_profiles.show', compact('profile'));
    }

    /** Show the edit form. */
    public function edit(): View
    {
        abort_unless(Gate::allows('update.school-profile'), 403);

        $profile = SchoolProfile::current();

        return view('school_profiles.edit', compact('profile'));
    }

    /** Update the school profile. */
    public function update(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('update.school-profile'), 403);

        $profile = SchoolProfile::current();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'npsn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('school_profiles', 'npsn')->ignore($profile->getKey()),
            ],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $profile->update($validated);

        return redirect()->route('school-profile.show')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
