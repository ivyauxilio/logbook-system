@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Edit Log Entry</h2>

  <form action="{{ route('log_entries.update', $logEntry->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
      <label>File Reference</label>
      <input type="text" name="file_reference" value="{{ $logEntry->file_reference }}" class="form-control">
    </div>

    <div class="mb-3">
      <label>Sender</label>
      <input type="text" name="sender" value="{{ $logEntry->sender }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Receiver</label>
      <input type="text" name="receiver" value="{{ $logEntry->receiver }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Contact Number</label>
      <input type="text" name="contact_number" value="{{ $logEntry->contact_number }}" class="form-control">
    </div>

    <div class="mb-3">
      <label>Description</label>
      <input type="text" name="description" value="{{ $logEntry->description }}" class="form-control">
    </div>

    <div class="mb-3">
      <label>Action Taken</label>
      <textarea name="action_taken" class="form-control">{{ $logEntry->action_taken }}</textarea>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="Pending" {{ $logEntry->status == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ $logEntry->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ $logEntry->status == 'Completed' ? 'selected' : '' }}>Completed</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Remarks</label>
      <textarea name="remarks" class="form-control">{{ $logEntry->remarks }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Update Entry</button>
    <a href="{{ route('log_entries.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection