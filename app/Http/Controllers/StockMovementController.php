<?php

namespace App\Http\Controllers;

use App\Enums\MovementType;
use App\Http\Requests\StockMovementRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index(Product $product)
    {
        $movements = $product->movements()->with('user')->latest()->latest('id')->paginate(10);

        return view('movements.index', compact('product', 'movements'));
    }

    public function store(StockMovementRequest $request, Product $product)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $product, $request) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);

            if (MovementType::from($data['type']) === MovementType::In) {
                $locked->increment('quantity', $data['quantity']);
            } else {
                // Baixa condicional: o banco garante que o saldo nunca fica negativo.
                $updated = Product::whereKey($locked->id)
                    ->where('quantity', '>=', $data['quantity'])
                    ->decrement('quantity', $data['quantity']);

                if (! $updated) {
                    throw ValidationException::withMessages([
                        'quantity' => "Saída maior que o estoque disponível ({$locked->quantity}).",
                    ]);
                }
            }

            $locked->movements()->create($data + ['user_id' => $request->user()->id]);
        });

        return redirect()->route('products.movements.index', $product)->with('success', 'Movimentação registrada!');
    }
}
