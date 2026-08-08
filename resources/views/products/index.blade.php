@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 fw-bold text-dark"><i class="bi bi-box-seam me-2"></i>Estoque de Medicamentos</h5>
        <form action="{{ route('products.index') }}" method="GET" class="d-flex gap-2" style="max-width: 350px;">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Buscar remédio, fabricante ou lote..." value="{{ $search }}">
            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Medicamento</th>
                        <th>Categoria</th>
                        <th>Fabricante / Lote</th>
                        <th>Qtd. Estoque</th>
                        <th>Validade</th>
                        <th>Preço</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        @php
                            $isExpired = \Carbon\Carbon::parse($product->expiration_date)->isPast();
                            $isExpiringSoon = \Carbon\Carbon::parse($product->expiration_date)->diffInDays(now()) <= 30 && !$isExpired;
                            $isLowStock = $product->quantity <= $product->min_quantity;
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($isLowStock)
                                    <span class="badge bg-danger ms-1" title="Abaixo do estoque mínimo">Estoque Baixo</span>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
                            <td>
                                <small class="text-muted d-block">{{ $product->manufacturer }}</small>
                                <small class="text-uppercase fw-bold">{{ $product->batch }}</small>
                            </td>
                            <td>
                                <strong>{{ $product->quantity }}</strong>
                                <small class="text-muted d-block">(Min: {{ $product->min_quantity }})</small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($product->expiration_date)->format('d/m/Y') }}
                                @if($isExpired)
                                    <span class="badge bg-danger d-block mt-1">VENCIDO</span>
                                @elseif($isExpiringSoon)
                                    <span class="badge bg-warning text-dark d-block mt-1">Vence em breve</span>
                                @endif
                            </td>
                            <td>R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este medicamento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Nenhum medicamento cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $products->appends(['search' => $search])->links() }}
        </div>
    @endif
</div>
@endsection
