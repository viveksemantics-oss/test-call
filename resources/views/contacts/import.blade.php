@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-file-import text-success me-2"></i> Import Contacts</h4>
                    <div>
                        <a href="{{ route('contacts.template') }}" class="btn btn-primary me-2">
                            <i class="fas fa-download"></i> Download Template
                        </a>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-7">
                            <div class="import-instructions mb-4">
                                <h5><i class="fas fa-info-circle text-info me-2"></i> Import Instructions</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                <strong>Step 1:</strong> Download the template CSV file using the button above
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                <strong>Step 2:</strong> Fill in your contact data in the template
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                <strong>Step 3:</strong> Save the file and upload it below
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                <strong>File Format:</strong> CSV (.csv)
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                <strong>Max Size:</strong> 5MB
                                            </li>
                                            <li>
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                <strong>Required Columns:</strong> name, phone
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5><i class="fas fa-table text-primary me-2"></i> Column Descriptions</h5>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Column Name</th>
                                                    <th>Required</th>
                                                    <th>Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><code>name</code></td>
                                                    <td><span class="badge bg-danger">Required</span></td>
                                                    <td>Contact's full name</td>
                                                </tr>
                                                <tr>
                                                    <td><code>phone</code></td>
                                                    <td><span class="badge bg-danger">Required</span></td>
                                                    <td>Contact's phone number</td>
                                                </tr>
                                                <tr>
                                                    <td><code>email</code></td>
                                                    <td><span class="badge bg-secondary">Optional</span></td>
                                                    <td>Email address</td>
                                                </tr>
                                                <tr>
                                                    <td><code>company</code></td>
                                                    <td><span class="badge bg-secondary">Optional</span></td>
                                                    <td>Company name</td>
                                                </tr>
                                                <tr>
                                                    <td><code>designation</code></td>
                                                    <td><span class="badge bg-secondary">Optional</span></td>
                                                    <td>Job title/position</td>
                                                </tr>
                                                <tr>
                                                    <td><code>address</code></td>
                                                    <td><span class="badge bg-secondary">Optional</span></td>
                                                    <td>Physical address</td>
                                                </tr>
                                                <tr>
                                                    <td><code>lead_source</code></td>
                                                    <td><span class="badge bg-secondary">Optional</span></td>
                                                    <td>How you found this lead</td>
                                                </tr>
                                                <tr>
                                                    <td><code>priority</code></td>
                                                    <td><span class="badge bg-secondary">Optional</span></td>
                                                    <td>low, medium, or high (default: medium)</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-upload text-success me-2"></i> Upload File</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('contacts.import.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="file" class="form-label fw-bold">Choose File</label>
                                            <div class="dropzone-wrapper">
                                                <div class="dropzone-content" id="dropzone">
                                                    <i class="fas fa-cloud-upload-alt fa-4x text-primary mb-3"></i>
                                                    <p class="mb-2">Drag & drop your file here</p>
                                                    <p class="text-muted small">or click to browse</p>
                                                    <input type="file" name="file" id="file" 
                                                           class="form-control @error('file') is-invalid @enderror"
                                                           accept=".csv,.txt">
                                                </div>
                                                @error('file')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div id="fileInfo" class="mt-2 text-muted small"></div>
                                        </div>

                                        <button type="submit" class="btn btn-success w-100" id="importBtn" disabled>
                                            <i class="fas fa-upload me-2"></i> Import Contacts
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted"><i class="fas fa-users me-2"></i>Total Contacts</span>
                                        <span class="badge bg-primary fs-6">{{ $totalContacts ?? 0 }}</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted"><i class="fas fa-clock me-2"></i>Last Import</span>
                                        <span class="badge bg-secondary">
                                            @if(isset($lastImport) && $lastImport)
                                                {{ $lastImport->created_at->diffForHumans() }}
                                            @else
                                                Never
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3 bg-warning bg-opacity-10">
                                <div class="card-body">
                                    <h6><i class="fas fa-exclamation-triangle text-warning me-2"></i> Tips</h6>
                                    <ul class="small mb-0">
                                        <li>Duplicate phone numbers will be automatically skipped</li>
                                        <li>Make sure the CSV file is UTF-8 encoded</li>
                                        <li>Use the template for best results</li>
                                    </ul>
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

@push('styles')
<style>
    .dropzone-wrapper {
        position: relative;
    }
    
    .dropzone-content {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 30px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fafafa;
        position: relative;
        min-height: 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .dropzone-content:hover {
        border-color: #0d6efd;
        background: #f0f7ff;
    }
    
    .dropzone-content.dragover {
        border-color: #0d6efd;
        background: #e3f0ff;
        transform: scale(1.02);
    }
    
    .dropzone-content input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    
    .dropzone-content .form-control {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        padding: 0;
        border: none;
    }
    
    .dropzone-content .form-control::-webkit-file-upload-button {
        display: none;
    }
    
    .import-instructions .list-group-item {
        border-left: none;
        border-right: none;
        padding: 10px 0;
    }
    
    .import-instructions .list-group-item:first-child {
        border-top: none;
        padding-top: 0;
    }
    
    .import-instructions .list-group-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    code {
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 13px;
        color: #dc3545;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // File input handler
    const fileInput = document.getElementById('file');
    const dropzone = document.getElementById('dropzone');
    const fileInfo = document.getElementById('fileInfo');
    const importBtn = document.getElementById('importBtn');

    // Handle file selection
    fileInput.addEventListener('change', function(e) {
        const file = this.files[0];
        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const fileType = file.name.split('.').pop().toUpperCase();
            
            // Check file size
            if (file.size > 5 * 1024 * 1024) {
                alert('File size exceeds 5MB limit. Please compress your file.');
                this.value = '';
                fileInfo.innerHTML = '';
                importBtn.disabled = true;
                dropzone.style.borderColor = '#dc3545';
                dropzone.style.background = '#fff5f5';
                return;
            }
            
            fileInfo.innerHTML = `
                <div class="alert alert-success py-2 mb-0">
                    <i class="fas fa-file-${fileType.toLowerCase()} me-2"></i>
                    <strong>${file.name}</strong> (${fileSize} MB)
                    <span class="badge bg-success ms-2">Ready to import</span>
                </div>
            `;
            importBtn.disabled = false;
            
            // Add visual feedback
            dropzone.style.borderColor = '#28a745';
            dropzone.style.background = '#f0fff4';
        } else {
            fileInfo.innerHTML = '';
            importBtn.disabled = true;
            dropzone.style.borderColor = '#ccc';
            dropzone.style.background = '#fafafa';
        }
    });

    // Drag and drop support
    dropzone.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });

    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });

    // Show loading on form submit
    document.querySelector('form').addEventListener('submit', function() {
        importBtn.disabled = true;
        importBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Importing...';
    });
});
</script>
@endpush