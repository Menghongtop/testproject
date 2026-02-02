@extends("Dashboard.Dashboard")
@section("contents")
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h1>Add New Product</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/saveproduct" enctype="multipart/form-data">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br>
        @error('name') <span style="color:red">{{ $message }}</span><br> @enderror

        <label>Quantity:</label><br>
        <input type="number" name="quantity" value="{{ old('quantity') }}"><br>
        @error('quantity') <span style="color:red">{{ $message }}</span><br> @enderror

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}"><br>
        @error('price') <span style="color:red">{{ $message }}</span><br> @enderror

        <label>Category:</label><br>
        <input type="text" name="category" value="{{ old('category') }}"><br>
        @error('category') <span style="color:red">{{ $message }}</span><br> @enderror

        <label>Product Image:</label><br>
        <input type="file" name="txtproimage" accept="image/*"><br>
        @error('txtproimage') <span style="color:red">{{ $message }}</span><br> @enderror

        <br>
        <button type="submit" name="save">Save</button>
        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>
@endsection
