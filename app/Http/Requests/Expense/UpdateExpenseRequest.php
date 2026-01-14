<?php

namespace App\Http\Requests\Expense;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenseRequest extends FormRequest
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
            'concept' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'provider_id' => 'required|exists:providers,id',
        ];
    }

    public function attributes()
    {
        return [
            'concept' => 'concepto',
            'description' => 'descripción',
            'amount' => 'monto',
            'date' => 'fecha',
            'provider_id' => 'proveedor',
        ];
    }
}
