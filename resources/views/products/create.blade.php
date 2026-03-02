@extends('layouts.app')
@section('content')
<h2>Add Product</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<form method="POST" action="{{ route('products.store') }}">
    @csrf
    <div class="mb-3">
        <label>Product Code</label>
        <input type="text" name="product_code" class="form-control" value="{{ old('product_code') }}">
    </div>
    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="product_name" class="form-control" value="{{ old('product_name') }}">
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
    </div>
    <button type="submit" class="btn btn-success">Save Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection