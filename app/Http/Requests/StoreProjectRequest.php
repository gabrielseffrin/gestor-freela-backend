<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
//        return false;
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'billing_type' => 'required|in:fixed,hourly',
            'status' => 'required|in:planejamento,ativo,pausado',

            'fixed_price' => 'required_if:billing_type,fixed|numeric|min:0',
            'hourly_rate' => 'required_if:billing_type,hourly|numeric|min:0',
        ];
    }
}
