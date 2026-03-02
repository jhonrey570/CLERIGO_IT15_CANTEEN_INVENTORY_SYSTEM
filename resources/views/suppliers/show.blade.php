@extends('layouts.app')
@section('content')
<h2>{{ $supplier->supplier_name }}</h2>
<p><strong>Code:</strong> {{ $supplier->supplier_code }}</p>
<p><strong>Email:</strong> {{ $supplier->contact_email }}</p>
<p><strong>Contact:</strong> {{ $supplier->contact_number }}</p>
<hr>
<h4>Products Supplied</h4>
@if($supplier->products->isEmpty())
    <p>No deliveries yet.</p>
@else
<table class="table table-bordered">
    <thead>
        <tr><th>Product</th><th>Quantity Delivered</th><th>Delivery Reference</th></tr>
    </thead>
    <tbody>
        @foreach($supplier->products as $product)
        <tr>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->pivot->quantity }}</td>
            <td>{{ $product->pivot->delivery_reference }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
<a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Back</a>
@endsection