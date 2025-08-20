<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\EventParticipation;

class PaymentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $participation;

   
    public function __construct(EventParticipation $participation)
    {
        $this->participation = $participation;
    }

    
    public function build()
    {
        return $this->subject('Payment Confirmation - ' . $this->participation->event->title)
                    ->view('emails.payment-confirmation')
                    ->with([
                        'participation' => $this->participation,
                        'event' => $this->participation->event,
                        'user' => $this->participation->user,
                        'confirmationNumber' => 'TKT-' . str_pad($this->participation->id, 6, '0', STR_PAD_LEFT)
                    ]);
    }
}
