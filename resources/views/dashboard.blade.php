@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Welcome, {{ Auth::user()->name }}!</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3 col-6 mb-3">
            <div class="small-box bg-info p-2">
                <div class="inner">
                    <h3>{{ $todayCalls }}</h3>
                    <p>Today's Calls</p>
                </div>
                <div class="icon">
                    <i class="fas fa-phone"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="small-box bg-warning p-2">
                <div class="inner">
                    <h3>{{ $pendingCalls }}</h3>
                    <p>Pending Calls</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="small-box bg-success p-2">
                <div class="inner">
                    <h3>{{ $completedCalls }}</h3>
                    <p>Completed Calls</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="small-box bg-primary p-2">
                <div class="inner">
                    <h3>{{ $totalContacts }}</h3>
                    <p>Total Contacts</p>
                </div>
                <div class="icon">
                    <i class="fas fa-address-book"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('calls.index') }}" class="btn btn-primary">
                        <i class="fas fa-phone"></i> View Today's Calls
                    </a>
                    <a href="{{ route('contacts.index') }}" class="btn btn-success">
                        <i class="fas fa-address-book"></i> Manage Contacts
                    </a>
                    <a href="{{ route('calls.export') }}" class="btn btn-info">
                        <i class="fas fa-file-export"></i> Export Calls
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Calls -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Calls</h5>
                </div>
                <div class="card-body">
                    @if($recentCalls->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Contact</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentCalls as $call)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $call->contact->name }}</td>
                                            <td>{{ $call->contact->phone_number }}</td>
                                            <td>
                                                <span style="color:#000" class="badge badge-{{ $call->status == 'completed' ? 'success' : ($call->status == 'pending' ? 'warning' : 'info') }}">
                                                    {{ ucwords(str_replace('_', ' ', $call->status)) }}
                                                </span>
                                            </td>
                                            <td>{{ $call->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <a href="{{ route('calls.index') }}" class="btn btn-sm btn-primary">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center">No recent calls found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .small-box {
        border-radius: 10px;
        padding: 20px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .small-box .inner {
        padding: 10px 0;
    }
    .small-box .icon {
        position: absolute;
        right: 15px;
        top: 15px;
        font-size: 50px;
        opacity: 0.3;
    }
    .bg-info { background: linear-gradient(45deg, #17a2b8, #0dcaf0); }
    .bg-warning { background: linear-gradient(45deg, #ffc107, #ffd60a); }
    .bg-success { background: linear-gradient(45deg, #28a745, #20c997); }
    .bg-primary { background: linear-gradient(45deg, #0d6efd, #0a58ca); }
</style>
@endpush