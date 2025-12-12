<?php

namespace App\Mail;

use App\Models\Merchant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MerchantCreatedByAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $merchant;
    public $password;

    public function __construct(Merchant $merchant, $password)
    {
        $this->merchant = $merchant;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Your Merchant Account Has Been Created - BShop')
                    ->view('emails.merchant-created-by-admin')
                    ->with([
                        'merchant' => $this->merchant,
                        'password' => $this->password,
                        'verificationUrl' => route('merchant.verification.verify', [
                            'id' => $this->merchant->id,
                            'hash' => sha1($this->merchant->email)
                        ]),
                    ]);
    }
}