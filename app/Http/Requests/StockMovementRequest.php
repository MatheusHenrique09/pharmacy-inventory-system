<?php

namespace App\Http\Requests;

use App\Enums\MovementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(MovementType::class)],
            'quantity' => 'required|integer|min:1|max:1000000',
            'reason' => 'required|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return ['type' => 'tipo', 'reason' => 'motivo'];
    }
}
