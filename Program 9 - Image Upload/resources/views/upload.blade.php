<!DOCTYPE html>
<html>
<head><title>Image Upload</title></head>
<body>
<h2>Upload Image</h2>
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<form action="/upload" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="image" accept="image/*" required>
    <button type="submit">Upload</button>
</form>
</body>
</html>
