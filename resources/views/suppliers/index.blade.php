@extends('layouts.app')
@section('content')
<h2>Suppliers</h2>
<a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">+ Add Supplier</a>
<table class="table table-bordered">
    <thead>
        <tr><th>Code</th><th>Name</th><th>Email</th><th>Contact</th><th>Action</th></tr>
    </thead>
    <tbody>
        @foreach($suppliers as $supplier)
        <tr>
            <td>{{ $supplier->supplier_code }}</td>
            <td>{{ $supplier->supplier_name }}</td>
            <td>{{ $supplier->contact_email }}</td>
            <td>{{ $supplier->contact_number }}</td>
            <td><a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-sm btn-info">View</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection