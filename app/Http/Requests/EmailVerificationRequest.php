<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class EmailVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Get user from route parameter instead of authenticated user
        $user = User::find($this->route('id'));
        
        if (!$user) {
            return false;
        }

        if (! hash_equals((string) $this->route('id'), (string) $user->getKey())) {
            return false;
        }

        if (! hash_equals((string) $this->route('hash'), sha1($user->getEmailForVerification()))) {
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
        $user = User::find($this->route('id'));
        
        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();

            event(new Verified($user));
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        return $validator;
    }

    /**
     * ပြင်ဆင်ချက်: Verification ပြီးရင် buyer login page ကို redirect လုပ်ပါ
     * ပြီးတော့ success message ပြပါ
     */
    public function redirectTo(): string
    {
        return route('buyer.login', ['verified' => 1]);
    }
}