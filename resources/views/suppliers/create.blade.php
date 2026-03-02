@extends('layouts.app')
@section('content')
<h2>Add Supplier</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<form method="POST" action="{{ route('suppliers.store') }}">
    @csrf
    <div class="mb-3">
        <label>Supplier Code</label>
        <input type="text" name="supplier_code" class="form-control" value="{{ old('supplier_code') }}">
    </div>
    <div class="mb-3">
        <label>Supplier Name</label>
        <input type="text" name="supplier_name" class="form-control" value="{{ old('supplier_name') }}">
    </div>
    <div class="mb-3">
        <label>Contact Email</label>
        <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email') }}">
    </div>
    <div class="mb-3">
        <label>Contact Number</label>
        <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}">
    </div>
    <button type="submit" class="btn btn-success">Save Supplier</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection