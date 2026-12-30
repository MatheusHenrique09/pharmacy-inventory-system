<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'unique' => 'Já existe um registro com este :attribute.',
    'string' => 'O campo :attribute deve ser um texto.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'numeric' => 'O campo :attribute deve ser um número.',
    'date' => 'O campo :attribute deve ser uma data válida.',
    'exists' => 'O valor selecionado para :attribute é inválido.',
    'max' => [
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
    ],
    'attributes' => [
        'category_id' => 'categoria',
        'name' => 'nome do medicamento',
        'manufacturer' => 'fabricante',
        'batch' => 'lote',
        'expiration_date' => 'data de validade',
        'quantity' => 'quantidade',
        'min_quantity' => 'estoque mínimo',
        'price' => 'preço',
    ],
];
