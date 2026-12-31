<?php

namespace App\Http\Requests;

// Na edição a quantidade fica de fora: o saldo só muda por movimentação.
class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        return collect(parent::rules())->except('quantity')->all();
    }
}
