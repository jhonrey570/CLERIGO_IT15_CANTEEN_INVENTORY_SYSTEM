@extends('layouts.app')
@section('content')
<h2>Products</h2>
<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">+ Add Product</a>
<table class="table table-bordered">
    <thead>
        <tr><th>Code</th><th>Name</th><th>Price</th><th>Stock</th><th>Action</th></tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->product_code }}</td>
            <td>{{ $product->product_name }}</td>
            <td>₱{{ $product->price }}</td>
            <td>{{ $product->current_stock }}</td>
            <td><a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info">View</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection