<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ExpertController extends Controller
{
    public function index(): Response
    {
        $experts = Expert::latest()->paginate(15);
        return Inertia::render('Admin/Experts/Index', [
            'experts' => $experts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'expert_code' => 'required|string|unique:experts,expert_code',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'institution' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'expertise_field' => 'required|string|max:255',
            'experience_years' => 'required|integer|min:0',
            'experience_summary' => 'nullable|string',
        ]);

        Expert::create($validated);

        return back()->with('success', 'Data pakar berhasil ditambahkan.');
    }

    public function update(Request $request, Expert $expert): RedirectResponse
    {
        $validated = $request->validate([
            'expert_code' => 'required|string|unique:experts,expert_code,' . $expert->id,
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'institution' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'expertise_field' => 'required|string|max:255',
            'experience_years' => 'required|integer|min:0',
            'experience_summary' => 'nullable|string',
        ]);

        $expert->update($validated);

        return back()->with('success', 'Data pakar berhasil diperbarui.');
    }

    public function destroy(Expert $expert): RedirectResponse
    {
        $expert->delete();
        return back()->with('success', 'Data pakar berhasil dihapus.');
    }
}
