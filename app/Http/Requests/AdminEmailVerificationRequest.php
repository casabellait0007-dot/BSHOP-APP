<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Admin;

class AdminEmailVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $admin = Admin::find($this->route('id'));
        
        if (!$admin) {
            return false;
        }

        if (! hash_equals((string) $this->route('id'), (string) $admin->getKey())) {
            return false;
        }

        if (! hash_equals((string) $this->route('hash'), sha1($admin->getEmailForVerification()))) {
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
        $admin = Admin::find($this->route('id'));
        
        if (!$admin) {
            return;
        }

        if (!$admin->hasVerifiedEmail()) {
            $admin->markEmailAsVerified();

            event(new Verified($admin));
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