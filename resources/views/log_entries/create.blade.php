@extends('layouts.app')

@section('content')
<div class="container">
  <h2>New Log Entry</h2>

  <form action="{{ route('log_entries.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>File Reference</label>
      <input type="text" name="file_reference" class="form-control">
    </div>

    <div class="mb-3">
      <label>Sender</label>
      <input type="text" name="sender" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Receiver</label>
      <input type="text" name="receiver" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Contact Number</label>
      <input type="text" name="contact_number" class="form-control">
    </div>

    <div class="mb-3">
      <label>Description</label>
      <input type="text" name="description" class="form-control">
    </div>

    <div class="mb-3">
      <label>Action Taken</label>
      <textarea name="action_taken" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Remarks</label>
      <textarea name="remarks" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Save Entry</button>
    <a href="{{ route('log_entries.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection