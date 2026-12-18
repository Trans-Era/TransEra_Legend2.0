<?php

namespace App\Http\Requests\Account;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email:rfc', 'max:255',
                Rule::unique(User::class, 'email')->ignore($this->user()->id),
            ],
            'adress' => ['nullable', 'string', 'max:255'],
            'birth' => ['nullable', 'date_format:Y-m-d', 'after:1900-01-01', 'before:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.max' => 'Votre nom est trop long (255 caractères maximum).',
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'email.max' => 'Cette adresse email est trop longue.',
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre compte.',
            'adress.max' => 'Votre adresse est trop longue (255 caractères maximum).',
            'birth.date_format' => 'Veuillez saisir une date de naissance valide.',
            'birth.after' => 'Veuillez saisir une date de naissance valide.',
            'birth.before' => 'La date de naissance doit être dans le passé.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->filled('name') ? trim((string) $this->input('name')) : null,
            'email' => Str::lower(trim((string) $this->input('email'))),
            'adress' => $this->filled('adress') ? trim((string) $this->input('adress')) : null,
            'birth' => $this->filled('birth') ? $this->input('birth') : null,
        ]);
    }
}
