<?php

namespace App\Jobs;

use App\Mail\FuelPriceSuggestionStatusMail;
use App\Models\FuelPriceSuggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendFuelPriceSuggestionStatusEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $suggestion;

    public $status;

    /**
     * Create a new job instance.
     */
    public function __construct(FuelPriceSuggestion $suggestion, string $status)
    {
        $this->suggestion = $suggestion;
        $this->status = $status;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->suggestion->user->email)
            ->send(new FuelPriceSuggestionStatusMail($this->suggestion, $this->status));
    }
}
