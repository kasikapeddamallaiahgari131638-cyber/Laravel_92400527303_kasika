@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="p-5 bg-light rounded-3">
        <h1>Welcome to Laravel Product Management</h1>
        <p class="lead">Blade template inheritance and Product API integration practical.</p>
        <a href="/products" class="btn btn-primary">View Products</a>
        <a href="/products/create" class="btn btn-success">Add Product</a>
    </div>
@endsection
