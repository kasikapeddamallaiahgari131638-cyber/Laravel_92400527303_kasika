@extends('layouts.app')

@section('title', 'Product List')

@section('content')
<h2 class="mb-3">Product Management</h2>
<a href="/products/create" class="btn btn-success mb-3">Add New Product</a>

<div id="status" class="mb-2" role="status"></div>

<div class="table-responsive">
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Action</th>
        </tr>
    </thead>
    <tbody id="productData">
        <tr><td colspan="5">Loading products...</td></tr>
    </tbody>
</table>
</div>

<script>
function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[char]);
}

async function loadProducts() {
    const tbody = document.getElementById('productData');
    const status = document.getElementById('status');

    try {
        const response = await fetch('/api/products', {
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error('Unable to fetch products.');
        const products = await response.json();

        if (!products.length) {
            tbody.innerHTML = '<tr><td colspan="5">No products found.</td></tr>';
            return;
        }

        tbody.innerHTML = products.map(product => `
            <tr>
                <td>${product.id}</td>
                <td>${escapeHtml(product.name)}</td>
                <td>${escapeHtml(product.price)}</td>
                <td>${escapeHtml(product.description)}</td>
                <td>
                    <button class="btn btn-danger btn-sm"
                        onclick="deleteProduct(${Number(product.id)})">Delete</button>
                </td>
            </tr>
        `).join('');
    } catch (error) {
        tbody.innerHTML = '<tr><td colspan="5">Could not load products. Check the server and API route.</td></tr>';
        status.textContent = error.message;
        status.className = 'text-danger mb-2';
    }
}

async function deleteProduct(id) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    try {
        const response = await fetch(`/api/products/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' }
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Delete failed.');
        document.getElementById('status').textContent = data.message;
        document.getElementById('status').className = 'text-success mb-2';
        loadProducts();
    } catch (error) {
        alert(error.message);
    }
}

loadProducts();
</script>
@endsection
