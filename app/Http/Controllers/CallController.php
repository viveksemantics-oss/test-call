<?php

namespace App\Http\Controllers;

use App\Models\CallRecord;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class CallController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of call records.
     */
    public function index(Request $request)
    {
        $query = CallRecord::with(['contact', 'user'])
                          ->where('user_id', Auth::id());

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('created_at', $request->date);
        } else {
            $query->whereDate('created_at', today());
        }

        // Search by contact name or phone
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('contact', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%");
            });
        }

        // Filter to only return the latest call record per contact
        $query->whereIn('id', function ($q) {
            $q->selectRaw('max(id)')
              ->from('call_records')
              ->groupBy('contact_id');
        });

        $callRecords = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get contacts for today's calls
        $todayContacts = Contact::where('user_id', Auth::id())
                               ->where(function ($query) {
                                   $query->whereDoesntHave('callRecords', function ($q) {
                                       $q->whereDate('created_at', today());
                                   })
                                   ->orWhereHas('latestCall', function ($q) {
                                       $q->whereDate('created_at', today())
                                         ->whereIn('status', ['pending', 'callback_later']);
                                   });
                               })
                               ->get();

        $statuses = CallRecord::STATUSES;
        $counts = $this->getStatusCounts();

        return view('calls.index', compact('callRecords', 'todayContacts', 'statuses', 'counts'));
    }

    /**
     * Get status counts for dashboard.
     */
    private function getStatusCounts()
    {
        $statuses = CallRecord::STATUSES;
        $counts = [];

        foreach (array_keys($statuses) as $status) {
            $counts[$status] = CallRecord::where('user_id', Auth::id())
                                       ->whereDate('created_at', today())
                                       ->where('status', $status)
                                       ->count();
        }

        return $counts;
    }

    /**
     * Store a new call record.
     */
    public function show($id)
    {
        $callRecord = CallRecord::with('contact')->findOrFail($id);

        if ($callRecord->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $callRecord
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contact_id' => 'required|exists:contacts,id',
            'status' => 'required|in:' . implode(',', array_keys(CallRecord::STATUSES)),
            'notes' => 'nullable|string|max:500',
            'call_duration' => 'nullable|integer|min:0',
            'next_follow_up' => 'nullable|date|after:now',
            'follow_up_reason' => 'required_with:next_follow_up|nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $callRecord = CallRecord::create([
                'user_id' => Auth::id(),
                'contact_id' => $request->contact_id,
                'call_type' => 'outgoing',
                'call_start_time' => $request->call_start_time ?? now(),
                'call_end_time' => $request->call_end_time ?? now(),
                'call_duration' => $request->call_duration,
                'status' => $request->status,
                'notes' => $request->notes,
                'next_follow_up' => $request->next_follow_up,
                'follow_up_reason' => $request->follow_up_reason
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Call record saved successfully',
                'data' => $callRecord
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save call record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update call status.
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:' . implode(',', array_keys(CallRecord::STATUSES)),
            'notes' => 'nullable|string|max:500',
            'next_follow_up' => 'nullable|date|after:now',
            'follow_up_reason' => 'required_with:next_follow_up|nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $callRecord = CallRecord::findOrFail($id);
            
            if ($callRecord->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $callRecord->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'next_follow_up' => $request->next_follow_up,
                'follow_up_reason' => $request->follow_up_reason
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Call status updated successfully',
                'data' => $callRecord
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update call status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Start a call from contact list.
     */
    public function startCall(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contact_id' => 'required|exists:contacts,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $contact = Contact::findOrFail($request->contact_id);
            
            if ($contact->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            // Check if there's already an ongoing call
            $existingCall = CallRecord::where('contact_id', $contact->id)
                                     ->where('user_id', Auth::id())
                                     ->where('status', 'pending')
                                     ->whereNull('call_end_time')
                                     ->latest()
                                     ->first();

            if ($existingCall) {
                return response()->json([
                    'success' => false,
                    'message' => 'There is already an ongoing call with this contact'
                ], 400);
            }

            $callRecord = CallRecord::create([
                'user_id' => Auth::id(),
                'contact_id' => $contact->id,
                'call_type' => 'outgoing',
                'call_start_time' => now(),
                'status' => 'pending',
                'notes' => 'Call initiated from dashboard'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Call started successfully',
                'data' => [
                    'call_id' => $callRecord->id,
                    'contact' => $contact,
                    'call_record' => $callRecord
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start call: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * End a call.
     */
    public function endCall(Request $request, $id)
    {
        try {
            $callRecord = CallRecord::findOrFail($id);
            
            if ($callRecord->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $callRecord->update([
                'call_end_time' => now(),
                'call_duration' => now()->diffInSeconds($callRecord->call_start_time),
                'status' => $request->status ?? 'completed'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Call ended successfully',
                'data' => $callRecord
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to end call: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get contacts for today's call list.
     */
    public function getContactsList()
    {
        try {
            $contacts = Contact::where('user_id', Auth::id())
                              ->where('is_active', true)
                              ->get()
                              ->map(function ($contact) {
                                  $lastCall = $contact->lastCall;
                                  return [
                                      'id' => $contact->id,
                                      'name' => $contact->name,
                                      'phone_number' => $contact->phone_number,
                                      'company' => $contact->company,
                                      'last_call_status' => $lastCall ? $lastCall->status : null,
                                      'last_call_date' => $lastCall ? $lastCall->created_at->format('Y-m-d H:i') : null,
                                      'priority' => $contact->priority
                                  ];
                              });

            return response()->json([
                'success' => true,
                'data' => $contacts
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch contacts: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export call records.
     */
    public function export(Request $request)
    {
        $query = CallRecord::with(['contact', 'user'])
                          ->where('user_id', Auth::id());

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $calls = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $fileName = 'call_records_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($calls) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID', 'Contact', 'Phone', 'Status', 'Duration', 
                'Call Start Time', 'Call End Time', 'Notes', 
                'Next Follow Up', 'Follow Up Reason', 'Created At'
            ]);

            // Data
            foreach ($calls as $call) {
                fputcsv($file, [
                    $call->id,
                    $call->contact->name,
                    $call->contact->phone_number,
                    $call->status,
                    $call->call_duration . ' seconds',
                    $call->call_start_time,
                    $call->call_end_time,
                    $call->notes,
                    $call->next_follow_up,
                    $call->follow_up_reason,
                    $call->created_at
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get contact call history.
     */
    public function getContactHistory($contactId)
    {
        try {
            $contact = Contact::findOrFail($contactId);
            
            if ($contact->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $history = $contact->callRecords()
                              ->orderBy('created_at', 'desc')
                              ->get()
                              ->map(function($record) {
                                  return [
                                      'id' => $record->id,
                                      'status' => $record->status,
                                      'status_label' => CallRecord::STATUSES[$record->status] ?? ucwords(str_replace('_', ' ', $record->status)),
                                      'notes' => $record->notes,
                                      'duration' => $record->call_duration ? gmdate('i:s', $record->call_duration) : '-',
                                      'date' => $record->created_at->format('Y-m-d H:i'),
                                      'next_follow_up' => $record->next_follow_up ? $record->next_follow_up->format('Y-m-d H:i') : null,
                                      'follow_up_reason' => $record->follow_up_reason
                                  ];
                              });

            return response()->json([
                'success' => true,
                'data' => $history
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch history: ' . $e->getMessage()
            ], 500);
        }
    }
}