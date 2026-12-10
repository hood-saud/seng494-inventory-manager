@extends('layouts.main')
@section('title', 'Products')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">INVENTORY OVERVIEW</p>
        <h1>Products</h1>
        <p class="muted">A clear view of your stock, down to the last item.</p>
    </div>

    @if(auth()->user()->role === 'admin')
        <a class="button" href="{{ route('products.create') }}">+ Add product</a>
    @endif
</div>

<div class="stats">
    <div class="stat">
        <span>Total products</span>
        <strong>{{ $stats['products'] }}</strong>
        <small>Across all suppliers</small>
    </div>

    <div class="stat">
        <span>Units in stock</span>
        <strong>{{ number_format($stats['units']) }}</strong>
        <small>Ready in your inventory</small>
    </div>

    <div class="stat warm">
        <span>Low-stock products</span>
        <strong>{{ $stats['low'] }}</strong>
        <small>Five units or fewer</small>
    </div>
</div>

<form class="toolbar" method="GET" action="{{ route('products.index') }}" id="product-search">
    <label class="sr-only" for="q">Search products</label>
    <input id="q" name="q" value="{{ request('q') }}"
           placeholder="Search product name or SKU" maxlength="100">

    <label class="sr-only" for="supplier_id">Filter supplier</label>
    <select id="supplier_id" name="supplier_id">
        <option value="">All suppliers</option>
        @foreach($suppliers as $supplier)
            <option value="{{ $supplier->id }}"
                    @selected((string) request('supplier_id') === (string) $supplier->id)>
                {{ $supplier->name }}
            </option>
        @endforeach
    </select>

    <label for="sort">Sort by</label>
    <select id="sort" name="sort">
        <option value="">Newest first</option>
        <option value="price_asc" @selected(request('sort') === 'price_asc')>
            Price: low to high
        </option>
        <option value="price_desc" @selected(request('sort') === 'price_desc')>
            Price: high to low
        </option>
        <option value="quantity_asc" @selected(request('sort') === 'quantity_asc')>
            Quantity: low to high
        </option>
        <option value="quantity_desc" @selected(request('sort') === 'quantity_desc')>
            Quantity: high to low
        </option>
    </select>

    <label class="check">
        <input name="stock" type="checkbox" value="low" @checked(request('stock') === 'low')>
        Low stock
    </label>

    <button class="button secondary">Search</button>
</form>

<p id="search-status" class="muted" role="status" aria-live="polite">
    Search updates as you type.
</p>

<div id="product-results">
    @include('products.results')
</div>
@endsection