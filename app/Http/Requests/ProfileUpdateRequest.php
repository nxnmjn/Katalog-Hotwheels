<?php

namespace App\Http\Requests;

use App\Models\Kolektor;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'NamaKolektor' => ['required', 'string', 'max:255'],
            'Email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(Kolektor::class, 'Email')->ignore($this->user()->id),
            ],
            'NoHp' => ['nullable', 'string', 'max:20'],
        ];
    }
}
