@extends('layouts.app')
@section('content')
<h2>New Stock Entry</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<form method="POST" action="{{ route('stock-entries.store') }}">
    @csrf
    <div class="mb-3">
        <label>Product</label>
        <select name="product_id" class="form-control">
            @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->product_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Supplier</label>
        <select name="supplier_id" class="form-control">
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" value="{{ old('quantity') }}">
    </div>
    <div class="mb-3">
        <label>Delivery Reference</label>
        <input type="text" name="delivery_reference" class="form-control" placeholder="e.g. DEL-2024-001" value="{{ old('delivery_reference') }}">
    </div>
    <button type="submit" class="btn btn-success">Save Entry</button>
    <a href="{{ route('stock-entries.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection