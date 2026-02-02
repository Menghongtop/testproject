@extends('Dashboard.Dashboard')

@section('title', 'User Report')

@section('contents')

<div class="table-responsive mt-4">
  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Email</th>
        <th>Message</th>
        <th>Sent At</th>
      </tr>
    </thead>
    <tbody>
      @forelse($messages as $msg)
        <tr>
          <td>{{ $msg->id }}</td>
          <td>{{ $msg->email }}</td>
          <td>{{ $msg->message }}</td>
          <td>{{ $msg->created_at->format('d M Y H:i') }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center">No messages found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
  <div class="d-flex justify-content-center">
    {{ $messages->links() }}
  </div>
</div>
@endsection