@extends('layouts.app')
@section('content')
<h2>{{ $product->product_name }}</h2>
<p><strong>Code:</strong> {{ $product->product_code }}</p>
<p><strong>Price:</strong> ₱{{ $product->price }}</p>
<p><strong>Current Stock:</strong> {{ $product->current_stock }} units</p>
<hr>
<h4>Suppliers Who Delivered This Product</h4>
@if($product->suppliers->isEmpty())
    <p>No stock entries yet.</p>
@else
<table class="table table-bordered">
    <thead>
        <tr><th>Supplier</th><th>Quantity</th><th>Delivery Reference</th><th>Date</th></tr>
    </thead>
    <tbody>
        @foreach($product->suppliers as $supplier)
        <tr>
            <td>{{ $supplier->supplier_name }}</td>
            <td>{{ $supplier->pivot->quantity }}</td>
            <td>{{ $supplier->pivot->delivery_reference }}</td>
            <td>{{ $supplier->pivot->created_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
<a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
@endsection