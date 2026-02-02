@extends("Dashboard.Dashboard")
@section("contents")
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Product List</h2>
        <a href="/addproduct" class="btn btn-primary">Add New Product</a>
    </div>

    <form action="{{ route('index.product') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search product..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-secondary">Search</button>
    </div>
</form>


    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Qty in Stock</th>
                <th>Price</th>
                <th>Category</th>
                <th>Images</th>
                <th width="150px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->qty }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->cat_title }}</td>
                <td>
                    <img src="{{ asset('product_image/' . $product->image) }}" 
                    alt="{{ $product->name }}" 
                    style="width: 70px; height: 70px; object-fit: cover; border-radius: 7px;">
                </td>
                <td>
                    <a href="{{url('edit',$product->id)}}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{url('delete',$product->id)}}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection