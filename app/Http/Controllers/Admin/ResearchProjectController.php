<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreResearchProjectRequest;
use App\Http\Requests\Admin\UpdateResearchProjectRequest;
use App\Models\AuditLog;
use App\Models\ResearchProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ResearchProjectController extends Controller
{
    public function index(): Response
    {
        $projects = ResearchProject::query()
            ->whereHas('members', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['creator:id,name', 'members:id,research_project_id,user_id,role'])
            ->withCount('members')
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/Projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Projects/Create');
    }

    public function store(StoreResearchProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = $request->user()->id;

        $project = DB::transaction(function () use ($validated) {
            /** @var ResearchProject $project */
            $project = ResearchProject::create($validated);

            $project->members()->create([
                'user_id' => auth()->id(),
                'role' => ProjectRole::Owner,
            ]);

            AuditLog::record(
                action: 'project.created',
                auditable: $project,
                projectId: $project->id,
                after: $validated,
            );

            return $project;
        });

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Proyek penelitian berhasil dibuat.');
    }

    public function show(ResearchProject $project): Response
    {
        $this->authorize('view', $project);

        $project->load([
            'creator:id,name',
            'members.user:id,name,email',
        ]);

        return Inertia::render('Admin/Projects/Show', [
            'project' => $project,
        ]);
    }

    public function edit(ResearchProject $project): Response
    {
        $this->authorize('update', $project);

        return Inertia::render('Admin/Projects/Edit', [
            'project' => $project,
        ]);
    }

    public function update(UpdateResearchProjectRequest $request, ResearchProject $project): RedirectResponse
    {
        $before = $project->only(array_keys($request->validated()));

        $project->update($request->validated());

        AuditLog::record(
            action: 'project.updated',
            auditable: $project,
            projectId: $project->id,
            before: $before,
            after: $request->validated(),
        );

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Proyek penelitian berhasil diperbarui.');
    }

    public function destroy(ResearchProject $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        AuditLog::record(
            action: 'project.archived',
            auditable: $project,
            projectId: $project->id,
            before: ['status' => $project->status->value],
            after: ['status' => ProjectStatus::Archived->value],
        );

        $project->update(['status' => ProjectStatus::Archived]);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proyek penelitian berhasil diarsipkan.');
    }
}
