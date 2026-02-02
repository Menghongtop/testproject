@extends("Dashboard.Dashboard")
@section('title','Edit Product')
@section('contents')

       <form action="{{url('update',$productEdits->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="txtid" value="{{ $productEdits->pro_id }}">
            <label for="product">Category Name:</label>
   
            <label for="product">Product Name:</label>
            <input type="text" name="txtproname" value="{{old('txtproname',$productEdits->name  ?? '') }}" class="form-control">
           
           
            <label for="product">Product Image:</label>
            <input type="file" name="txtproimage" class="form-control">
            <img src="../../product_image/{{ $productEdits->image}}" width="200px">
            <br/>

            <label for="product">Product Qty:</label>
            <input type="text" name="txtproqty" value="{{old('txtproqty',$productEdits->qty  ?? '') }}" class="form-control">

            <label for="product">Product Price:</label>
            <input type="text" name="txtproprice" value="{{old('txtproprice',$productEdits->price  ?? '') }}" class="form-control">

            <button type="submit" class="btn btn-primary">Save Change</button>
        </form>
@endsection