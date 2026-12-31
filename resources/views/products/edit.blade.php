@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold text-dark"><i class="bi bi-pencil me-2"></i>Editar Medicamento</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nome do Medicamento</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Categoria</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fabricante / Laboratório</label>
                            <input type="text" name="manufacturer" class="form-control" value="{{ old('manufacturer', $product->manufacturer) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Código do Lote</label>
                            <input type="text" name="batch" class="form-control" value="{{ old('batch', $product->batch) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Quantidade</label>
                            <input type="number" class="form-control" value="{{ $product->quantity }}" disabled>
                            <a class="form-text" href="{{ route('products.movements.index', $product) }}">Registrar entrada ou saída</a>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Estoque Mínimo (Alerta)</label>
                            <input type="number" name="min_quantity" class="form-control" value="{{ old('min_quantity', $product->min_quantity) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Preço (R$)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Data de Validade</label>
                            <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date', $product->expiration_date->format('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-repeat me-1"></i> Atualizar Medicamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
