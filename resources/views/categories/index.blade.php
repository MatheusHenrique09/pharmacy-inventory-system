@extends('layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-4">Categorias</h1>

<form action="{{ route('categories.store') }}" method="POST" class="card card-body mb-4">
    @csrf
    <label class="form-label" for="name">Nova categoria</label>
    <div class="d-flex gap-2">
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255">
        <button type="submit" class="btn btn-primary">Adicionar</button>
    </div>
</form>

<div class="card overflow-hidden">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nome</th><th>Medicamentos</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products_count }}@if($category->deleted_products_count) <small class="text-muted">(+{{ $category->deleted_products_count }} excluídos)</small>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary me-1" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir esta categoria?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir" @disabled($category->products_count + $category->deleted_products_count > 0)><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center py-4 text-muted">Nenhuma categoria cadastrada.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
