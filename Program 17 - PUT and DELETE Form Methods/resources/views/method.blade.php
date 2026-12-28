<!DOCTYPE html>
<html><body>
<form action="/update" method="POST">
    @csrf
    @method('PUT')
    <button type="submit">Update</button>
</form>

<form action="/remove" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
</body></html>
