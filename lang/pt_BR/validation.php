<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'unique' => 'Já existe um registro com este :attribute.',
    'email' => 'Informe um e-mail válido.',
    'confirmed' => 'A confirmação de :attribute não confere.',
    'lowercase' => 'Use apenas letras minúsculas em :attribute.',
    'in' => 'O valor selecionado para :attribute é inválido.',
    'enum' => 'O valor selecionado para :attribute é inválido.',
    'string' => 'O campo :attribute deve ser um texto.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'numeric' => 'O campo :attribute deve ser um número.',
    'date' => 'O campo :attribute deve ser uma data válida.',
    'exists' => 'O valor selecionado para :attribute é inválido.',
    'max' => [
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
    ],
    'min' => [
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
    ],

    'attributes' => [
        'email' => 'e-mail',
        'password' => 'senha',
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
