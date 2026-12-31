@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center gap-3 mb-4">
    <div class="ps-icon"><i class="bi bi-box-seam"></i></div>
    <div class="me-auto">
        <h1 class="h3 fw-bold mb-0">Estoque de Medicamentos</h1>
        <span class="text-muted">Controle de quantidades e validades</span>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('products.trashed') }}"><i class="bi bi-clock-history me-1"></i> Excluídos</a>
    <a class="btn btn-primary" href="{{ route('products.create') }}"><i class="bi bi-plus-lg me-1"></i> Novo Medicamento</a>
</div>

<div class="row g-3 mb-4">
    @foreach([
        '' => ['Total', 'primary', 'box-seam'],
        'estoque-baixo' => ['Estoque baixo', 'danger', 'graph-down-arrow'],
        'vencendo' => ['Vencendo em 30 dias', 'warning', 'clock'],
        'vencidos' => ['Vencidos', 'danger', 'exclamation-octagon'],
    ] as $key => [$label, $color, $icon])
        <div class="col-6 col-xl-3">
            <a class="card card-body ps-stat h-100 {{ $status === $key ? 'active' : '' }}" href="{{ route('products.index', array_filter(['status' => $key, 'search' => $search])) }}">
                <span class="text-muted"><i class="bi bi-{{ $icon }} text-{{ $color }} me-1"></i>{{ $label }}</span>
                <strong class="text-dark">{{ $counts[$key] }}</strong>
            </a>
        </div>
    @endforeach
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 ps-cards">
            <thead>
                <tr>
                    @foreach(['name' => 'Medicamento', 'category' => 'Categoria', 'manufacturer' => 'Fabricante / Lote', 'quantity' => 'Qtd. Estoque', 'expiration_date' => 'Validade', 'price' => 'Preço'] as $column => $label)
                        @php($next = $sort === $column && $direction === 'asc' ? 'desc' : 'asc')
                        <th @if($sort === $column) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $column, 'direction' => $next, 'page' => null]) }}">
                                {{ $label }}
                                <i class="bi bi-{{ $sort !== $column ? 'arrow-down-up text-muted' : ($direction === 'asc' ? 'arrow-up' : 'arrow-down') }} small"></i>
                            </a>
                        </th>
                    @endforeach
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    @php($color = ['primary', 'success', 'info', 'secondary', 'dark'][$product->category_id % 5])
                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->isLowStock())
                                <span class="badge text-bg-danger ms-1" data-status="low">Estoque Baixo</span>
                            @endif
                        </td>
                        <td data-label="Categoria"><span class="badge rounded-pill bg-{{ $color }}-subtle text-{{ $color }}-emphasis">{{ $product->category->name }}</span></td>
                        <td data-label="Fabricante">{{ $product->manufacturer }}<small class="d-block text-muted">Lote: {{ $product->batch }}</small></td>
                        <td data-label="Estoque">
                            <strong class="{{ $product->isLowStock() ? 'text-danger' : '' }}">{{ $product->quantity }}</strong>
                            <span class="d-xl-block">{{ $product->quantity === 1 ? 'unidade' : 'unidades' }}</span>
                            <small class="d-block text-muted">Mínimo: {{ $product->min_quantity }}</small>
                        </td>
                        <td data-label="Validade">
                            {{ $product->expiration_date->format('d/m/Y') }}
                            @php([$state, $tone] = $product->isExpired() ? ['expired', 'danger'] : ($product->isExpiringSoon() ? ['soon', 'warning'] : ['ok', 'success']))
                            <span class="badge d-block mt-1 bg-{{ $tone }}-subtle text-{{ $tone }}-emphasis" data-status="{{ $state }}">{{ $product->validityLabel() }}</span>
                        </td>
                        <td data-label="Preço" class="text-nowrap">R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('products.movements.index', $product) }}" class="btn btn-sm btn-outline-secondary me-1" aria-label="Movimentar estoque" title="Movimentar estoque"><i class="bi bi-arrow-left-right"></i></a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este medicamento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Nenhum medicamento encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white py-3">
        @if($products->hasPages())
            {{ $products->links() }}
        @else
            <span class="text-muted">Medicamentos listados: <strong>{{ $products->total() }}</strong></span>
        @endif
    </div>
</div>
@endsection
