<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Mail\InvitationMail;
use App\Models\Expert;
use App\Models\Invitation;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class InvitationController extends Controller
{
    public function index(QuestionnaireVersion $version): Response
    {
        $this->authorize('view', $version->questionnaire->project);

        $version->load(['invitations.expert']);
        $experts = Expert::all(); // Untuk dropdown saat invite

        return Inertia::render('Admin/Questionnaires/Versions/Invitations', [
            'project' => $version->questionnaire->project,
            'version' => $version,
            'experts' => $experts,
        ]);
    }

    public function store(Request $request, QuestionnaireVersion $version): RedirectResponse
    {
        $this->authorize('update', $version->questionnaire->project);

        $validated = $request->validate([
            'expert_id' => 'required|exists:experts,id',
        ]);

        // Cek apakah pakar sudah diundang ke versi ini
        $exists = $version->invitations()->where('expert_id', $validated['expert_id'])->exists();
        if ($exists) {
            return back()->with('error', 'Pakar ini sudah diundang ke versi kuesioner ini.');
        }

        $plainToken = Str::random(40);
        
        $invitation = $version->invitations()->create([
            'expert_id' => $validated['expert_id'],
            'token_hash' => hash('sha256', $plainToken),
            'status' => InvitationStatus::Pending,
            'expires_at' => now()->addDays(14), // Default valid 14 hari
        ]);

        // Send email
        Mail::to($invitation->expert->email)->send(new InvitationMail($invitation, $plainToken));

        $invitation->update(['sent_at' => now()]);

        return back()->with('success', 'Undangan berhasil dikirim ke email pakar.');
    }

    public function revoke(QuestionnaireVersion $version, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $version->questionnaire->project);

        $invitation->update([
            'status' => InvitationStatus::Revoked,
            'revoked_at' => now(),
        ]);

        return back()->with('success', 'Undangan berhasil dibatalkan.');
    }
}
