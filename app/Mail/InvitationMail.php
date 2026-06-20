<?php

namespace App\Mail;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $invitation;
    public $plainToken;
    public $projectTitle;

    public function __construct(Invitation $invitation, string $plainToken)
    {
        $this->invitation = $invitation;
        $this->plainToken = $plainToken;
        // Kita load relasi ke atas agar mudah di template
        $this->projectTitle = $invitation->questionnaireVersion->questionnaire->project->title;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Undangan Pakar: ' . $this->projectTitle,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.invitation',
            with: [
                'expertName' => $this->invitation->expert->full_name,
                'questionnaireTitle' => $this->invitation->questionnaireVersion->public_title,
                'verifyUrl' => route('invitation.verify', ['token' => $this->plainToken]),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
