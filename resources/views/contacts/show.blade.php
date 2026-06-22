@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Contact Details</h4>
                    <div>
                        <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Name</th>
                                    <td>{{ $contact->name }}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{ $contact->phone_number }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $contact->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Company</th>
                                    <td>{{ $contact->company ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Designation</th>
                                    <td>{{ $contact->designation ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Priority</th>
                                    <td>
                                        <span class="badge bg-{{ $contact->priority == 'high' ? 'danger' : ($contact->priority == 'medium' ? 'warning' : 'info') }}">
                                            {{ ucfirst($contact->priority) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge bg-{{ $contact->is_active ? 'success' : 'secondary' }}">
                                            {{ $contact->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Lead Source</th>
                                    <td>{{ $contact->lead_source ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $contact->address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $contact->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $contact->updated_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Call History</h5>
                                </div>
                                <div class="card-body">
                                    @if($callRecords->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Duration</th>
                                                        <th>Notes</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($callRecords as $call)
                                                        <tr>
                                                            <td>{{ $call->created_at->format('Y-m-d H:i') }}</td>
                                                            <td>
                                                                <span class="badge bg-{{ $call->status == 'completed' ? 'success' : ($call->status == 'pending' ? 'warning' : 'info') }}">
                                                                    {{ ucwords(str_replace('_', ' ', $call->status)) }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $call->call_duration ? gmdate('i:s', $call->call_duration) : '-' }}</td>
                                                            <td>{{ Str::limit($call->notes, 30) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        {{ $callRecords->links() }}
                                    @else
                                        <p class="text-center">No call records found.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection