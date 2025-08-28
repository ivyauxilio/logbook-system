@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Log Entry Details</h2>

  <table class="table table-bordered">
    <tr>
      <th>File Reference</th>
      <td>{{ $logEntry->file_reference }}</td>
    </tr>
    <tr>
      <th>Sender</th>
      <td>{{ $logEntry->sender }}</td>
    </tr>
    <tr>
      <th>Receiver</th>
      <td>{{ $logEntry->receiver }}</td>
    </tr>
    <tr>
      <th>Contact Number</th>
      <td>{{ $logEntry->contact_number }}</td>
    </tr>
    <tr>
      <th>Description</th>
      <td>{{ $logEntry->description }}</td>
    </tr>
    <tr>
      <th>Action Taken</th>
      <td>{{ $logEntry->action_taken }}</td>
    </tr>
    <tr>
      <th>Status</th>
      <td>{{ $logEntry->status }}</td>
    </tr>
    <tr>
      <th>Remarks</th>
      <td>{{ $logEntry->remarks }}</td>
    </tr>
    <tr>
      <th>Date</th>
      <td>{{ $logEntry->created_at->format('Y-m-d H:i') }}</td>
    </tr>
  </table>

  <a href="{{ route('log_entries.index') }}" class="btn btn-primary">Back</a>
</div>
@endsection