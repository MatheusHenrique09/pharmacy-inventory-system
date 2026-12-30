<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('categories.index')->with('success', 'Categoria cadastrada com sucesso!');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        // A migration apaga em cascata; aqui impedimos perder medicamentos sem querer.
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Não é possível excluir uma categoria que tem medicamentos.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoria removida com sucesso!');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate(
            ['name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($category)]],
            [],
            ['name' => 'nome da categoria'],
        );
    }
}
