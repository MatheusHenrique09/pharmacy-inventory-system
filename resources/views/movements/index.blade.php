@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">{{ $product->name }}</h1>
        <span class="text-muted">Lote {{ $product->batch }} · Estoque atual: <strong>{{ $product->quantity }}</strong></span>
    </div>
    <a href="{{ route($product->trashed() ? 'products.trashed' : 'products.index') }}" class="btn btn-outline-secondary">Voltar</a>
</div>

@if($product->trashed())
    <div class="alert alert-secondary">Medicamento excluído: o histórico é somente leitura.</div>
@else
<form action="{{ route('products.movements.store', $product) }}" method="POST" class="card card-body mb-4">
    @csrf
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label" for="type">Tipo</label>
            <select id="type" name="type" class="form-select">
                <option value="in" @selected(old('type') === 'in')>Entrada</option>
                <option value="out" @selected(old('type') === 'out')>Saída</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="quantity">Quantidade</label>
            <input type="number" id="quantity" name="quantity" min="1" class="form-control" value="{{ old('quantity') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="reason">Motivo</label>
            <input type="text" id="reason" name="reason" class="form-control" maxlength="255" value="{{ old('reason') }}" placeholder="Compra, venda, descarte..." required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Registrar</button>
        </div>
    </div>
</form>
@endif

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Data</th><th>Tipo</th><th>Quantidade</th><th>Motivo</th><th>Usuário</th></tr></thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td class="text-nowrap">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge {{ $movement->type === \App\Enums\MovementType::In ? 'text-bg-success' : 'text-bg-danger' }}">{{ $movement->type->label() }}</span></td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->reason }}</td>
                        <td>{{ $movement->user?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Nenhuma movimentação registrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($movements->hasPages())
        <div class="card-footer bg-white py-3">{{ $movements->links() }}</div>
    @endif
</div>
@endsection
