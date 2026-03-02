<!DOCTYPE html>
<html>
<head>
    <title>Canteen Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="/">🍱 Canteen Inventory</a>
    <div>
        <a href="/products" class="text-white me-3">Products</a>
        <a href="/suppliers" class="text-white me-3">Suppliers</a>
        <a href="/stock-entries" class="text-white">Stock Entries</a>
    </div>
</nav>
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>