@extends('Dashboard.masterpage') 
@section('content')
  <h2>Search results for "{{ $query }}"</h2>

  @forelse($products as $product)
    <div class="card mb-2">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <strong>{{ $product->name }}</strong>
          @if(!empty($product->description))
            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 120) }}</div>
          @endif
        </div>
        <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-primary">
          View
        </a>
      </div>
    </div>
  @empty
    <p>No results found.</p>
  @endforelse
@endsection