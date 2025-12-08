<?php

namespace App\Mail;

use App\Models\FuelPriceSuggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FuelPriceSuggestionStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $suggestion;

    public $status;

    /**
     * Create a new message instance.
     */
    public function __construct(FuelPriceSuggestion $suggestion, string $status)
    {
        $this->suggestion = $suggestion;
        $this->status = $status;
    }

    public function build()
    {
        $statusLabel = match ($this->status) {
            'approved' => 'aprovada',
            'rejected' => 'rejeitada',
            default => $this->status,
        };

        return $this
            ->subject("Sua sugestão de preço foi {$statusLabel}")
            ->view('emails.fuel_price_suggestion_status')
            ->with([
                'userName' => $this->suggestion->user->name,
                'fuelName' => $this->suggestion->fuelPrice->fuel->name,
                'stationName' => $this->suggestion->fuelPrice->station->name,
                'suggestedPrice' => $this->suggestion->suggested_price,
                'status' => $statusLabel,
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
