<?php

namespace App\Http\Requests\Auth;

use App\Models\Otp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyOtpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'size:' . Otp::CODE_LENGTH, 'regex:' . Otp::CODE_PATTERN],
            'type' => ['required', 'string', Rule::in(Otp::getTypes())],
            'remember_me' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'identifier.required' => 'L\'email ou le numéro de téléphone est requis.',
            'code.required' => 'Le code de vérification est requis.',
            'code.size' => 'Le code doit contenir exactement 6 caractères.',
            'code.regex' => 'Le code doit contenir des lettres majuscules (A–Z) et des chiffres (0–9).',
            'type.required' => 'Le type d\'OTP est requis.',
            'type.in' => 'Le type d\'OTP est invalide.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Normalize identifier
        $identifier = $this->identifier ?? '';
        if (!is_string($identifier)) {
            return;
        }

        // If it looks like a phone number, normalize it
        if (preg_match('/^[\d\s\-+()]+$/', $identifier)) {
            $phone = preg_replace('/[^0-9+]/', '', $identifier);

            if ($phone && !str_starts_with($phone, '+')) {
                if (str_starts_with($phone, '6') && strlen($phone) === 9) {
                    $phone = '+242' . $phone;
                } elseif (str_starts_with($phone, '237')) {
                    $phone = '+' . $phone;
                }
            }

            $this->merge(['identifier' => $phone]);
        } else {
            // Assume it's an email, normalize to lowercase
            $this->merge(['identifier' => strtolower($identifier)]);
        }

        // Accept lowercase typing and spaces from copying an email.
        if (is_string($this->input('code'))) {
            $this->merge(['code' => strtoupper(preg_replace('/\s/', '', $this->input('code')))]);
        }
    }
}
