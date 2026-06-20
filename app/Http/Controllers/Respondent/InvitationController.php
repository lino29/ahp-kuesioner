<?php

namespace App\Http\Controllers\Respondent;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InvitationController extends Controller
{
    public function verify(Request $request, $token)
    {
        $hashedToken = hash('sha256', $token);
        
        $invitation = Invitation::where('token_hash', $hashedToken)->first();

        if (!$invitation) {
            return Inertia::render('Respondent/Error', [
                'message' => 'Tautan undangan tidak valid atau sudah dihapus.'
            ]);
        }

        if ($invitation->status === InvitationStatus::Revoked) {
            return Inertia::render('Respondent/Error', [
                'message' => 'Tautan undangan telah dibatalkan oleh peneliti.'
            ]);
        }

        if ($invitation->expires_at && $invitation->expires_at->isPast()) {
            return Inertia::render('Respondent/Error', [
                'message' => 'Tautan undangan ini telah kedaluwarsa.'
            ]);
        }

        // Tandai dibuka jika baru pertama kali
        if ($invitation->status === InvitationStatus::Pending) {
            $invitation->update([
                'status' => InvitationStatus::Opened,
                'opened_at' => now(),
            ]);
        }

        // Set session for respondent
        $request->session()->put('respondent_invitation_id', $invitation->id);
        $request->session()->put('respondent_expert_id', $invitation->expert_id);
        $request->session()->put('respondent_version_id', $invitation->questionnaire_version_id);

        // Redirect ke halaman intro/consent (M4)
        return redirect()->route('respondent.intro');
    }
}
