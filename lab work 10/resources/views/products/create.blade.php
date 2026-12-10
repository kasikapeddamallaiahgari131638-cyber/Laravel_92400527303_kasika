@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="mb-4">Add New Product</h2>
        <div id="formMessage" class="mb-3" role="alert"></div>

        <form id="productForm">
            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" id="name" class="form-control" maxlength="255" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Product Price</label>
                <input type="number" id="price" class="form-control" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="/products" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

<script>
document.getElementById('productForm').addEventListener('submit', async function (event) {
    event.preventDefault();

    const message = document.getElementById('formMessage');
    const product = {
        name: document.getElementById('name').value.trim(),
        price: document.getElementById('price').value,
        description: document.getElementById('description').value.trim()
    };

    try {
        const response = await fetch('/api/products', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(product)
        });

        const data = await response.json();

        if (!response.ok) {
            const errors = Object.values(data.errors || {}).flat().join(' ');
            throw new Error(errors || data.message || 'Unable to save product.');
        }

        message.textContent = data.message;
        message.className = 'alert alert-success';
        window.location.href = '/products';
    } catch (error) {
        message.textContent = error.message;
        message.className = 'alert alert-danger';
    }
});
</script>
@endsection
