<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // O usuário de demonstração nunca é criado em produção
        if (app()->environment('local', 'testing')) {
            User::create([
                'name' => 'Usuário Demo',
                'email' => 'demo@pharmastock.test',
                'password' => 'demo1234', // apenas para demonstração local
            ]);
        }

        // 1. Criar Categorias de Exemplo
        $analgesicos = Category::create(['name' => 'Analgésicos e Antitérmicos']);
        $antibioticos = Category::create(['name' => 'Antibióticos']);
        $vitaminas = Category::create(['name' => 'Vitaminas e Suplementos']);

        // 2. Criar Medicamentos de Exemplo
        Product::create([
            'category_id' => $analgesicos->id,
            'name' => 'Dipirona Sódica 500mg',
            'manufacturer' => 'Lab Aurora',
            'batch' => 'LOTE-8842',
            'expiration_date' => now()->addDays(15)->format('Y-m-d'), // Próximo de vencer (15 dias)
            'quantity' => 120,
            'min_quantity' => 10,
            'price' => 8.50,
        ]);

        Product::create([
            'category_id' => $antibioticos->id,
            'name' => 'Amoxicilina 500mg',
            'manufacturer' => 'Lab Boreal',
            'batch' => 'LOTE-1092',
            'expiration_date' => now()->addMonths(6)->format('Y-m-d'),
            'quantity' => 3, // Estoque baixo (Abaixo do mínimo)
            'min_quantity' => 5,
            'price' => 24.90,
        ]);

        Product::create([
            'category_id' => $vitaminas->id,
            'name' => 'Vitamina C 1g Efervescente',
            'manufacturer' => 'Lab Cerrado',
            'batch' => 'LOTE-3041',
            'expiration_date' => now()->addYear()->format('Y-m-d'),
            'quantity' => 45,
            'min_quantity' => 10,
            'price' => 15.00,
        ]);

        Product::create([
            'category_id' => $analgesicos->id,
            'name' => 'Paracetamol 750mg',
            'manufacturer' => 'Lab Aurora',
            'batch' => 'LOTE-5520',
            'expiration_date' => now()->subDays(10)->format('Y-m-d'), // Vencido
            'quantity' => 30,
            'min_quantity' => 10,
            'price' => 6.75,
        ]);

        // Histórico inicial, para o saldo ter origem registrada
        Product::all()->each(fn (Product $product) => $product->movements()->create([
            'type' => 'in',
            'quantity' => $product->quantity,
            'reason' => 'Estoque inicial',
        ]));
    }
}
