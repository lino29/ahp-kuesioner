<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\ResearchProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class QuestionnaireController extends Controller
{
    public function index(ResearchProject $project): Response
    {
        $this->authorize('view', $project);

        $questionnaires = $project->questionnaires()
            ->withCount('versions')
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/Questionnaires/Index', [
            'project' => $project,
            'questionnaires' => $questionnaires,
        ]);
    }

    public function create(ResearchProject $project): Response
    {
        $this->authorize('update', $project);

        return Inertia::render('Admin/Questionnaires/Create', [
            'project' => $project,
        ]);
    }

    public function store(Request $request, ResearchProject $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $questionnaire = DB::transaction(function () use ($project, $validated) {
            $q = $project->questionnaires()->create($validated);
            
            // Auto-create Version 1
            $q->versions()->create([
                'version_number' => 1,
                'status' => 'draft',
                'public_title' => $validated['name'],
            ]);

            return $q;
        });

        return redirect()->route('admin.projects.questionnaires.show', [$project, $questionnaire])
            ->with('success', 'Kuesioner berhasil dibuat.');
    }

    public function show(ResearchProject $project, Questionnaire $questionnaire): Response
    {
        $this->authorize('view', $project);

        $questionnaire->load(['versions' => function ($query) {
            $query->latest('version_number');
        }]);

        return Inertia::render('Admin/Questionnaires/Show', [
            'project' => $project,
            'questionnaire' => $questionnaire,
        ]);
    }

    public function edit(ResearchProject $project, Questionnaire $questionnaire): Response
    {
        $this->authorize('update', $project);

        return Inertia::render('Admin/Questionnaires/Edit', [
            'project' => $project,
            'questionnaire' => $questionnaire,
        ]);
    }

    public function update(Request $request, ResearchProject $project, Questionnaire $questionnaire): RedirectResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $questionnaire->update($validated);

        return redirect()->route('admin.projects.questionnaires.show', [$project, $questionnaire])
            ->with('success', 'Kuesioner berhasil diperbarui.');
    }

    public function destroy(ResearchProject $project, Questionnaire $questionnaire): RedirectResponse
    {
        $this->authorize('update', $project);

        $questionnaire->delete();

        return redirect()->route('admin.projects.questionnaires.index', $project)
            ->with('success', 'Kuesioner berhasil dihapus.');
    }
}
