<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Imports\ContactsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the contacts.
     */
    public function index(Request $request)
    {
        $query = Contact::where('user_id', Auth::id());

        // Search filter
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('company', 'LIKE', "%{$search}%");
            });
        }

        // Priority filter
        if ($request->has('priority') && $request->priority != '') {
            $query->where('priority', $request->priority);
        }

        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('is_active', $request->status == 'active');
        }

        $contacts = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created contact in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:contacts',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'lead_source' => 'nullable|string|max:255',
            'priority' => 'required|in:low,medium,high'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Contact::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'company' => $request->company,
            'designation' => $request->designation,
            'address' => $request->address,
            'lead_source' => $request->lead_source,
            'priority' => $request->priority,
            'is_active' => true
        ]);

        return redirect()->route('contacts.index')
            ->with('success', 'Contact created successfully!');
    }

    /**
     * Display the specified contact.
     */
    public function show(Contact $contact)
    {
        // Check if contact belongs to the authenticated user
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $callRecords = $contact->callRecords()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('contacts.show', compact('contact', 'callRecords'));
    }

    /**
     * Show the form for editing the specified contact.
     */
    public function edit(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:contacts,phone_number,' . $contact->id,
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'lead_source' => 'nullable|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $contact->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'company' => $request->company,
            'designation' => $request->designation,
            'address' => $request->address,
            'lead_source' => $request->lead_source,
            'priority' => $request->priority,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('contacts.index')
            ->with('success', 'Contact updated successfully!');
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted successfully!');
    }

    /**
     * Toggle contact active status.
     */
    public function toggleStatus(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $contact->update([
            'is_active' => !$contact->is_active
        ]);

        return redirect()->back()
            ->with('success', 'Contact status updated successfully!');
    }
     /**
     * Show import form.
     */
    public function showImportForm()
    {
        $totalContacts = Contact::where('user_id', Auth::id())->count();
        $lastImport = Contact::where('user_id', Auth::id())
                            ->where('lead_source', 'Import')
                            ->latest()
                            ->first();
        
        return view('contacts.import', compact('totalContacts', 'lastImport'));
    }

    /**
     * Import contacts from file.
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:csv,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $import = new ContactsImport();
            $import->import($request->file('file')->getRealPath());

            $importedCount = $import->getImportedCount();
            $skippedCount = $import->getSkippedCount();
            $errors = $import->getErrors();

            $message = "✅ Successfully imported {$importedCount} contacts.";
            if ($skippedCount > 0) {
                $message .= " ⚠️ Skipped {$skippedCount} contacts.";
            }

            if (!empty($errors)) {
                $message .= " Details: " . implode('; ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " and " . (count($errors) - 5) . " more errors.";
                }
            }

            return redirect()->route('contacts.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', '❌ Failed to import contacts: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contacts_template.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fputs($file, "\xEF\xBB\xBF");
            
            // Add headers
            fputcsv($file, [
                'name',
                'phone', 
                'email',
                'company',
                'designation',
                'address',
                'lead_source',
                'priority'
            ]);

            // Add sample data
            fputcsv($file, [
                'John Doe',
                '1234567890',
                'john@example.com',
                'ABC Company',
                'Manager',
                '123 Main Street, City',
                'Website',
                'high'
            ]);

            fputcsv($file, [
                'Jane Smith',
                '0987654321',
                'jane@example.com',
                'XYZ Corp',
                'Director',
                '456 Oak Avenue, Town',
                'Referral',
                'medium'
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}