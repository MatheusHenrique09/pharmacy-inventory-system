@extends('layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-4">Editar categoria</h1>

<form action="{{ route('categories.update', $category) }}" method="POST" class="card card-body">
    @csrf
    @method('PUT')
    <label class="form-label" for="name">Nome</label>
    <input type="text" id="name" name="name" class="form-control mb-3" value="{{ old('name', $category->name) }}" required maxlength="255">
    <div class="text-end">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>
@endsection
