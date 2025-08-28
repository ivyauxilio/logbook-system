@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Logbook Entries</h2>
  <a href="{{ route('log_entries.create') }}" class="btn btn-primary mb-3">+ New Entry</a>

  @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>File Ref</th>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Contact</th>
        <th>Description</th>
        <th>Action Taken</th>
        <th>Status</th>
        <th>Remarks</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach($logs as $log)
      <tr>
        <td>{{ $log->file_reference }}</td>
        <td>{{ $log->sender }}</td>
        <td>{{ $log->receiver }}</td>
        <td>{{ $log->contact_number }}</td>
        <td>{{ $log->description }}</td>
        <td>{{ $log->action_taken }}</td>
        <td>{{ $log->status }}</td>
        <td>{{ $log->remarks }}</td>
        <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
        <td>
          <a href="{{ route('log_entries.show', $log->id) }}" class="btn btn-sm btn-info">View</a>
          <a href="{{ route('log_entries.edit', $log->id) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('log_entries.destroy', $log->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this entry?')">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $logs->links() }}
</div>
@endsection