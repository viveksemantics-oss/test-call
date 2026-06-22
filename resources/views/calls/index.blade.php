@extends('layouts.app')

@section('title', 'Daily Call Tracing')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Daily Call Tracing</h4>
                    <div>
                        <a href="{{ route('calls.export', request()->all()) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-export"></i> Export
                        </a>
                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addContactModal">
                            <i class="fas fa-plus"></i> Add Contact
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Status Summary -->
                    <div class="row mb-4">
                        @foreach($counts as $status => $count)
                            <div class="col-md-2 col-6 mb-2">
                                <div class="small-box bg-{{ $status == 'pending' ? 'warning' : ($status == 'completed' ? 'success' : 'info') }}">
                                    <div class="inner">
                                        <h3>{{ $count }}</h3>
                                        <p>{{ ucwords(str_replace('_', ' ', $status)) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Filters -->
                    <form method="GET" action="{{ route('calls.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="date" name="date" class="form-control" value="{{ request('date', date('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">All Status</option>
                                    @foreach($statuses as $key => $label)
                                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" placeholder="Search contact..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('calls.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <!-- Contacts to Call -->
                    <div class="mb-4">
                        <h5>Contacts to Call Today</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Company</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($todayContacts as $contact)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $contact->name }}</td>
                                            <td>{{ $contact->phone_number }}</td>
                                            <td>{{ $contact->company ?? '-' }}</td>
                                            <td>
                                                <span style="color:#000" class="badge badge-{{ $contact->priority == 'high' ? 'danger' : ($contact->priority == 'medium' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($contact->priority) }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $lastCall = $contact->lastCall;
                                                @endphp
                                                @if($lastCall)
                                                    <span style="color:#000" class="badge badge-{{ $lastCall->status == 'completed' ? 'success' : ($lastCall->status == 'pending' ? 'warning' : 'info') }}">
                                                        {{ ucwords(str_replace('_', ' ', $lastCall->status)) }}
                                                    </span>
                                                    <small class="d-block text-muted">{{ $lastCall->created_at->diffForHumans() }}</small>
                                                @else
                                                    <span style="color:#000" class="badge badge-secondary">No calls yet</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-primary btn-sm start-call-btn" data-contact-id="{{ $contact->id }}">
                                                    <i class="fas fa-phone"></i> Call
                                                </button>
                                                <button class="btn btn-secondary btn-sm add-follow-up-btn" 
                                                        data-contact-id="{{ $contact->id }}" 
                                                        data-contact-name="{{ $contact->name }}">
                                                    <i class="fas fa-plus"></i> Follow Up
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No contacts to call today</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Call Records -->
                    <h5>Today's Call Records</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Contact</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Duration</th>
                                    <th>Time</th>
                                    <th>Notes</th>
                                    <th>Follow Up</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($callRecords as $call)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $call->contact->name }}</td>
                                        <td>
                                            <a href="tel:{{ $call->contact->phone_number }}" 
                                               class="phone-link" 
                                               title="Call {{ $call->contact->name }}">
                                                <i class="fas fa-phone-alt text-success me-1"></i>
                                                {{ $call->contact->phone_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge-{{ $call->status == 'completed' ? 'success' : ($call->status == 'pending' ? 'warning' : 'info') }}">
                                                {{ ucwords(str_replace('_', ' ', $call->status)) }}
                                            </span>
                                        </td>
                                        <td>{{ $call->call_duration ? gmdate('i:s', $call->call_duration) : '-' }}</td>
                                        <td>{{ $call->created_at->format('H:i') }}</td>
                                        <td>{{ Str::limit($call->notes, 50) }}</td>
                                        <td>
                                            @if($call->next_follow_up)
                                                <small>{{ $call->next_follow_up->format('Y-m-d H:i') }}</small>
                                                <br>
                                                <small>{{ $call->follow_up_reason }}</small>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-info update-status-btn" data-id="{{ $call->id }}" title="Update Call Notes">
                                                    <i class="fas fa-edit"></i> Update
                                                </button>
                                                <button class="btn btn-sm btn-secondary add-follow-up-btn" 
                                                        data-contact-id="{{ $call->contact->id }}" 
                                                        data-contact-name="{{ $call->contact->name }}" title="Add New Follow Up">
                                                    <i class="fas fa-plus"></i> Follow Up
                                                </button>
                                                <button class="btn btn-sm btn-dark view-history-btn" 
                                                        data-contact-id="{{ $call->contact->id }}" 
                                                        data-contact-name="{{ $call->contact->name }}" title="View History">
                                                    <i class="fas fa-history"></i> History
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No call records for today</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $callRecords->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call Status Update Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                                                <h5 class="modal-title">Update Call Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
            <form id="updateStatusForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="call_id" id="call_id">
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="status" class="form-control" required>
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Next Follow Up</label>
                        <input type="datetime-local" name="next_follow_up" id="next_follow_up" class="form-control">
                    </div>

                    <div class="form-group" id="follow_up_reason_group" style="display:none;">
                        <label>Follow Up Reason</label>
                        <input type="text" name="follow_up_reason" id="follow_up_reason" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Follow Up Modal -->
<div class="modal fade" id="addFollowUpModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Follow Up for <span id="followUpContactName" class="text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addFollowUpForm">
                @csrf
                <input type="hidden" name="contact_id" id="follow_up_contact_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="follow_up_status" class="form-control" required>
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $key == 'completed' ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" id="follow_up_notes" class="form-control" rows="3" required placeholder="Enter follow-up details..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Next Follow Up</label>
                        <input type="datetime-local" name="next_follow_up" id="follow_up_next_follow_up" class="form-control">
                    </div>

                    <div class="form-group" id="follow_up_reason_group_new" style="display:none;">
                        <label>Follow Up Reason</label>
                        <input type="text" name="follow_up_reason" id="follow_up_reason_new" class="form-control">
                    </div>
                    
                    <div id="followUpHistorySection" class="mt-4 border-top pt-3" style="display:none; max-height: 250px; overflow-y: auto;">
                        <h6 class="fw-bold mb-2 text-secondary"><i class="fas fa-history me-1"></i> Previous Follow Ups</h6>
                        <div id="followUpHistoryContent"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Follow Up</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Call History Modal -->
<div class="modal fade" id="callHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Follow Up History - <span id="historyContactName" class="text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 450px; overflow-y: auto;">
                <div id="callHistoryEmpty" class="text-center py-4 text-muted" style="display:none;">
                    <i class="fas fa-history fa-3x mb-3 text-secondary"></i>
                    <p class="mb-0">No history found for this contact.</p>
                </div>
                <div class="table-responsive" id="callHistoryTableContainer">
                    <table class="table table-bordered table-sm table-striped">
                        <thead>
                            <tr class="table-secondary">
                                <th>Date/Time</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Next Follow Up</th>
                            </tr>
                        </thead>
                        <tbody id="callHistoryTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Start Call Modal -->
<div class="modal fade" id="startCallModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Call Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="callDetails">
                <div class="text-center">
                    <h4 id="callerName"></h4>
                    <p id="callerPhone"></p>
                    <p id="callerCompany"></p>
                    <div class="call-timer" id="callTimer">00:00</div>
                    <div class="mt-3">
                        <button class="btn btn-danger" id="endCallBtn">End Call</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    let callInterval;
    let callSeconds = 0;
    let currentCallId = null;

    // Start Call
    $('.start-call-btn').click(function() {
        const contactId = $(this).data('contact-id');
        
        $.ajax({
            url: '{{ route("calls.start") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                contact_id: contactId
            },
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    currentCallId = data.call_id;
                    
                    $('#callerName').text(data.contact.name);
                    $('#callerPhone').text(data.contact.phone_number);
                    $('#callerCompany').text(data.contact.company || '');
                    
                    $('#startCallModal').modal('show');
                    startTimer();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Failed to start call');
            }
        });
    });

    // End Call
    $('#endCallBtn').click(function() {
        if (currentCallId) {
            const status = prompt('Enter call status (completed, not_picked, voicemail, busy, no_answer):', 'completed');
            if (status) {
                $.ajax({
                    url: `/calls/end-call/${currentCallId}`,
                    method: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: status
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Call ended successfully');
                            $('#startCallModal').modal('hide');
                            stopTimer();
                            location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Failed to end call');
                    }
                });
            }
        }
    });

    // Update Status
    $('.update-status-btn').click(function() {
        const callId = $(this).data('id');
        $('#call_id').val(callId);
        
        // Load current data
        $.ajax({
            url: `/calls/${callId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    $('#status').val(data.status);
                    $('#notes').val(data.notes || '');
                    if (data.next_follow_up) {
                        $('#next_follow_up').val(data.next_follow_up.replace(' ', 'T'));
                    }
                    $('#follow_up_reason').val(data.follow_up_reason || '');
                }
            }
        });
        
        $('#updateStatusModal').modal('show');
    });

    // Handle Follow Up Reason visibility
    $('#next_follow_up').change(function() {
        if ($(this).val()) {
            $('#follow_up_reason_group').show();
            $('#follow_up_reason').prop('required', true);
        } else {
            $('#follow_up_reason_group').hide();
            $('#follow_up_reason').prop('required', false);
        }
    });

    // Submit Update Status Form
    $('#updateStatusForm').submit(function(e) {
        e.preventDefault();
        const callId = $('#call_id').val();
        
        $.ajax({
            url: `/calls/${callId}/status`,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    toastr.success('Status updated successfully');
                    $('#updateStatusModal').modal('hide');
                    location.reload();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Failed to update status');
            }
        });
    });

    // Add Follow Up
    $('.add-follow-up-btn').click(function() {
        const contactId = $(this).data('contact-id');
        const contactName = $(this).data('contact-name');
        
        $('#follow_up_contact_id').val(contactId);
        $('#followUpContactName').text(contactName);
        $('#follow_up_status').val('completed');
        $('#follow_up_notes').val('');
        $('#follow_up_next_follow_up').val('');
        $('#follow_up_reason_group_new').hide();
        $('#follow_up_reason_new').prop('required', false).val('');
        
        // Load history to the bottom of the form
        $('#followUpHistoryContent').html('<div class="text-center py-2"><i class="fas fa-spinner fa-spin"></i> Loading history...</div>');
        $('#followUpHistorySection').show();

        $.ajax({
            url: `/calls/contacts/${contactId}/history`,
            method: 'GET',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let html = '<div class="list-group small">';
                    response.data.forEach(function(item) {
                        html += `
                            <div class="list-group-item py-2 bg-light mb-1 border-start border-4 border-info">
                                <div class="d-flex w-100 justify-content-between">
                                    <span class="badge bg-secondary">${item.status_label}</span>
                                    <small class="text-muted">${item.date}</small>
                                </div>
                                <p class="mb-1 mt-1 text-dark" style="font-size: 13px;">${item.notes || 'No notes'}</p>
                                ${item.next_follow_up ? `<small class="text-primary d-block" style="font-size: 11px;"><strong>Next:</strong> ${item.next_follow_up} (${item.follow_up_reason || ''})</small>` : ''}
                            </div>
                        `;
                    });
                    html += '</div>';
                    $('#followUpHistoryContent').html(html);
                } else {
                    $('#followUpHistorySection').hide();
                }
            },
            error: function() {
                $('#followUpHistorySection').hide();
            }
        });
        
        $('#addFollowUpModal').modal('show');
    });

    // View History Popup
    $('.view-history-btn').click(function() {
        const contactId = $(this).data('contact-id');
        const contactName = $(this).data('contact-name');
        
        $('#historyContactName').text(contactName);
        $('#callHistoryTableBody').html('<tr><td colspan="4" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');
        $('#callHistoryTableContainer').show();
        $('#callHistoryEmpty').hide();

        $.ajax({
            url: `/calls/contacts/${contactId}/history`,
            method: 'GET',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(function(item) {
                        html += `
                            <tr>
                                <td>${item.date}</td>
                                <td><span class="badge bg-info text-dark">${item.status_label}</span></td>
                                <td>${item.notes || '-'}</td>
                                <td>
                                    ${item.next_follow_up ? `
                                        <div><strong>Date:</strong> ${item.next_follow_up}</div>
                                        <div><strong>Reason:</strong> ${item.follow_up_reason || '-'}</div>
                                    ` : '-'}
                                </td>
                            </tr>
                        `;
                    });
                    $('#callHistoryTableBody').html(html);
                } else {
                    $('#callHistoryTableContainer').hide();
                    $('#callHistoryEmpty').show();
                }
            },
            error: function() {
                $('#callHistoryTableContainer').hide();
                $('#callHistoryEmpty').show();
            }
        });

        $('#callHistoryModal').modal('show');
    });

    // Handle Follow Up Reason visibility for new follow-up
    $('#follow_up_next_follow_up').change(function() {
        if ($(this).val()) {
            $('#follow_up_reason_group_new').show();
            $('#follow_up_reason_new').prop('required', true);
        } else {
            $('#follow_up_reason_group_new').hide();
            $('#follow_up_reason_new').prop('required', false);
        }
    });

    // Submit Add Follow Up Form
    $('#addFollowUpForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("calls.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    toastr.success('Follow up logged successfully');
                    $('#addFollowUpModal').modal('hide');
                    location.reload();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Failed to log follow up');
            }
        });
    });

    // Timer functions
    function startTimer() {
        callSeconds = 0;
        clearInterval(callInterval);
        callInterval = setInterval(function() {
            callSeconds++;
            const minutes = Math.floor(callSeconds / 60);
            const seconds = callSeconds % 60;
            $('#callTimer').text(
                String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0')
            );
        }, 1000);
    }

    function stopTimer() {
        clearInterval(callInterval);
        callSeconds = 0;
        $('#callTimer').text('00:00');
    }
});
</script>
@endpush
@endsection