@extends('layouts.app')
@section('content')
<h2>Stock Entries</h2>
<a href="{{ route('stock-entries.create') }}" class="btn btn-primary mb-3">+ New Stock Entry</a>
<table class="table table-bordered">
    <thead>
        <tr><th>Product</th><th>Supplier</th><th>Quantity</th><th>Delivery Reference</th><th>Date</th></tr>
    </thead>
    <tbody>
        @foreach($entries as $entry)
        <tr>
            <td>{{ $entry->product->product_name }}</td>
            <td>{{ $entry->supplier->supplier_name }}</td>
            <td>{{ $entry->quantity }}</td>
            <td>{{ $entry->delivery_reference }}</td>
            <td>{{ $entry->created_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection