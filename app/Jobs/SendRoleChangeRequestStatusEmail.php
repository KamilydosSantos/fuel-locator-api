<?php

namespace App\Jobs;

use App\Mail\RoleChangeRequestStatusMail;
use App\Models\RoleChangeRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendRoleChangeRequestStatusEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request;

    public $status;

    /**
     * Create a new job instance.
     */
    public function __construct(RoleChangeRequest $request, string $status)
    {
        $this->request = $request;
        $this->status = $status;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Mail::to($this->request->user->email)
                ->send(new RoleChangeRequestStatusMail(
                    $this->request,
                    $this->status
                ));

            $this->request->update([
                'email_status' => 'sent',
            ]);
        } catch (\Throwable $e) {
            $this->request->update([
                'email_status' => 'failed',
            ]);

            throw $e;
        }
    }
}
