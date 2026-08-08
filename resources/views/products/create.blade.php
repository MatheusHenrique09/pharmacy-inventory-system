@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold text-dark"><i class="bi bi-plus-circle me-2"></i>Cadastrar Novo Medicamento</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nome do Medicamento</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Categoria</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Selecione...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fabricante / Laboratório</label>
                            <input type="text" name="manufacturer" class="form-control" value="{{ old('manufacturer') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Código do Lote</label>
                            <input type="text" name="batch" class="form-control" value="{{ old('batch') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Quantidade</label>
                            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 0) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Estoque Mínimo (Alerta)</label>
                            <input type="number" name="min_quantity" class="form-control" value="{{ old('min_quantity', 5) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Preço (R$)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" placeholder="0,00" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Data de Validade</label>
                            <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date') }}" required>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Salvar Medicamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
