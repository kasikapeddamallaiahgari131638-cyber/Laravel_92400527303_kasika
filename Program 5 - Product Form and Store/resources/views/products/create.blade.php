<!DOCTYPE html>
<html>
<head><title>Add Product</title></head>
<body>
<h2>Add Product</h2>
<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <label>Product Name</label>
    <input type="text" name="name" required>
    <br><br>
    <label>Product Price</label>
    <input type="number" name="price" step="0.01" min="0" required>
    <br><br>
    <button type="submit">Save Product</button>
</form>
</body>
</html>
