<?php

namespace App\Http\Controllers;

use App\Models\LogEntry;
use Illuminate\Http\Request;

class LogEntryController extends Controller
{
    /**
     * Display a listing of the log entries.
     */
    public function index(Request $request)
    {
        // Optional: search and filter
        $query = LogEntry::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('file_reference', 'like', "%$search%")
                  ->orWhere('sender', 'like', "%$search%")
                  ->orWhere('receiver', 'like', "%$search%")
                  ->orWhere('status', 'like', "%$search%");
        }

        $logs = $query->latest()->paginate(10);

        return view('log_entries.index', compact('logs'));
    }

    /**
     * Show the form for creating a new log entry.
     */
    public function create()
    {
        return view('log_entries.create');
    }

    /**
     * Store a newly created log entry in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file_reference' => 'nullable|string|max:255',
            'sender' => 'required|string|max:255',
            'receiver' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:255',
            'action_taken' => 'nullable|string',
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        LogEntry::create($request->all());

        return redirect()->route('log_entries.index')
            ->with('success', 'Log entry added successfully.');
    }

    /**
     * Display the specified log entry.
     */
    public function show(LogEntry $logEntry)
    {
        return view('log_entries.show', compact('logEntry'));
    }

    /**
     * Show the form for editing the specified log entry.
     */
    public function edit(LogEntry $logEntry)
    {
        return view('log_entries.edit', compact('logEntry'));
    }

    /**
     * Update the specified log entry in storage.
     */
    public function update(Request $request, LogEntry $logEntry)
    {
        $request->validate([
            'file_reference' => 'nullable|string|max:255',
            'sender' => 'required|string|max:255',
            'receiver' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:255',
            'action_taken' => 'nullable|string',
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $logEntry->update($request->all());

        return redirect()->route('log_entries.index')
            ->with('success', 'Log entry updated successfully.');
    }

    /**
     * Remove the specified log entry from storage.
     */
    public function destroy(LogEntry $logEntry)
    {
        $logEntry->delete();

        return redirect()->route('log_entries.index')
            ->with('success', 'Log entry deleted successfully.');
    }
}