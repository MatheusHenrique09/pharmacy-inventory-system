<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products', 'products as deleted_products_count' => fn ($query) => $query->onlyTrashed()])->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')->with('success', 'Categoria cadastrada com sucesso!');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        // Medicamentos excluídos também contam: o histórico deles depende da categoria.
        if ($category->products()->withTrashed()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Não é possível excluir uma categoria que tem medicamentos, mesmo excluídos.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoria removida com sucesso!');
    }
}
