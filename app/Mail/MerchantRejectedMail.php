<?php

namespace App\Mail;

use App\Models\Merchant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MerchantRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $merchant;

    public function __construct(Merchant $merchant)
    {
        $this->merchant = $merchant;
    }

    public function build()
    {
        return $this->subject('Your Merchant Account Application - BShop')
                    ->view('emails.merchant-rejected')
                    ->with([
                        'merchant' => $this->merchant,
                    ]);
    }
}