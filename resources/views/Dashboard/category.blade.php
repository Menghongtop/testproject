@extends("Dashboard.Dashboard")

@section("title", "Dashboard")

@section("contents")

<div class="container mt-5">
    <h2 class="mb-4 text-center">Category List</h2>

    <div class="row">
        @foreach($categorys as $category)
            <div class="col-md-4 mb-4">
                <div class="card border-primary shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">{{ $category->cat_title }}</h5>
                        <hr>
                        <p class="card-text">
                            <strong>Created At:</strong><br>
                            <span class="text-muted">{{ $category->created_at }}</span><br><br>
                            <strong>Updated At:</strong><br>
                            <span class="text-muted">{{ $category->updated_at }}</span>
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
