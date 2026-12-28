<!DOCTYPE html>
<html><body>
<form action="/contact" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Enter Name" required>
    <button type="submit">Submit</button>
</form>
</body></html>
