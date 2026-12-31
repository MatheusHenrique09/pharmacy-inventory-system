@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Medicamentos excluídos</h1>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Voltar</a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Medicamento</th><th>Lote</th><th>Excluído em</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->batch }}</td>
                        <td>{{ $product->deleted_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end text-nowrap"><a href="{{ route('products.movements.index', $product) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ver histórico"><i class="bi bi-clock-history"></i></a>
                            <form action="{{ route('products.restore', $product) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-arrow-counterclockwise"></i> Restaurar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">Nenhum medicamento excluído.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white py-3">{{ $products->links() }}</div>
    @endif
</div>
@endsection
