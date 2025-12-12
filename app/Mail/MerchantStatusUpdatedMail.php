<?php

namespace App\Mail;

use App\Models\Merchant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MerchantStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $merchant;
    public $oldStatus;
    public $newStatus;

    public function __construct(Merchant $merchant, $oldStatus, $newStatus)
    {
        $this->merchant = $merchant;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function build()
    {
        $subject = 'Merchant Account Status Update - BShop';
        
        if ($this->newStatus === 'suspended') {
            $subject = '⚠️ Your Merchant Account Has Been Suspended - BShop';
        }

        return $this->subject($subject)
                    ->view('emails.merchant-status-updated')
                    ->with([
                        'merchant' => $this->merchant,
                        'oldStatus' => $this->oldStatus,
                        'newStatus' => $this->newStatus,
                    ]);
    }
}