<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Merchant;

class MerchantEmailVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $merchant = Merchant::find($this->route('id'));
        
        if (!$merchant) {
            return false;
        }

        if (! hash_equals((string) $this->route('id'), (string) $merchant->getKey())) {
            return false;
        }

        if (! hash_equals((string) $this->route('hash'), sha1($merchant->getEmailForVerification()))) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            //
        ];
    }

    /**
     * Fulfill the email verification request.
     */
    public function fulfill(): void
    {
        $merchant = Merchant::find($this->route('id'));
        
        if (!$merchant->hasVerifiedEmail()) {
            $merchant->markEmailAsVerified();

            event(new Verified($merchant));
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        return $validator;
    }
}