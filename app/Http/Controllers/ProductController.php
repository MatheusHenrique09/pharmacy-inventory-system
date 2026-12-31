<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    private const SORTABLE = ['name', 'category', 'manufacturer', 'quantity', 'expiration_date', 'price'];

    private const FILTERS = ['lowStock' => 'estoque-baixo', 'expiringSoon' => 'vencendo', 'expired' => 'vencidos'];

    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $scope = array_search($request->query('status'), self::FILTERS, true);
        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : null;
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        $products = Product::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('manufacturer', 'like', "%{$search}%")
                        ->orWhere('batch', 'like', "%{$search}%");
                });
            })
            ->when($scope, fn ($query) => $query->{$scope}())
            ->when($sort, function ($query) use ($sort, $direction) {
                $column = $sort === 'category'
                    ? Category::select('name')->whereColumn('categories.id', 'products.category_id')
                    : $sort;
                $query->orderBy($column, $direction);
            }, fn ($query) => $query->latest())
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            '' => Product::count(),
            'estoque-baixo' => Product::lowStock()->count(),
            'vencendo' => Product::expiringSoon()->count(),
            'vencidos' => Product::expired()->count(),
        ];
        $status = $scope ? self::FILTERS[$scope] : '';

        return view('products.index', compact('products', 'search', 'counts', 'status', 'sort', 'direction'));
    }

    public function trashed()
    {
        $products = Product::onlyTrashed()->latest('deleted_at')->paginate(10);

        return view('products.trashed', compact('products'));
    }

    public function restore(Product $product)
    {
        $product->restore();

        return redirect()->route('products.trashed')->with('success', 'Medicamento restaurado com sucesso!');
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            $product = Product::create($validated);

            if ($product->quantity > 0) {
                $product->movements()->create([
                    'user_id' => $request->user()->id,
                    'type' => 'in',
                    'quantity' => $product->quantity,
                    'reason' => 'Estoque inicial',
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Medicamento cadastrado com sucesso!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Medicamento atualizado com sucesso!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Medicamento removido com sucesso!');
    }
}
