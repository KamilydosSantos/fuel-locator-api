<?php

namespace App\Mail;

use App\Models\RoleChangeRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RoleChangeRequestStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $request;

    public $status;

    /**
     * Create a new message instance.
     */
    public function __construct(RoleChangeRequest $request, string $status)
    {
        $this->request = $request;
        $this->status = $status;
    }

    public function build()
    {
        $statusText = $this->status === 'approved'
            ? 'aprovada'
            : 'rejeitada';

        return $this
            ->subject("Sua solicitação foi {$statusText}")
            ->view('emails.role_change_request_status')
            ->with([
                'userName' => $this->request->user->name,
                'status' => $statusText,
            ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
