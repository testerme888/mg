@extends('admin.layouts.main')
@section('mains')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
    input, textarea {
        border-width: 1px !important;
    }

    .input-group-text {
        border-width: 1px !important;
    }
</style>

<!--start page wrapper -->     
<div class="page-wrapper">
    <div class="page-content">
        
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3">Dashboard</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Support</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Breadcrumb -->

     
        <!-- Message History -->
 <div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header text-white rounded-top-4 py-3" style="background:#b0bac2 ">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Support Message History</h5>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success shadow-sm border-0 rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if($supportMessages->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-striped">
                            <thead class="bg-light">
                                <tr class="text-muted">
                                    <th>#</th>
                                    <th>Message</th>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Sent At</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supportMessages as $index => $msg)
                                    <tr>
                                        <td class="fw-bold">{{ $index + 1 }}</td>
                                        <td>{{ Str::limit($msg->message, 80) }}</td>
                                        <td>
                                            @if($msg->file_path)
                                                <a href="{{ url('storage/app/public/' . $msg->file_path) }}" 
                                                   target="_blank" 
                                                   class="btn btn-outline-secondary btn-sm shadow-sm rounded-pill px-3">
                                                    <i class="bi bi-paperclip me-1"></i> View
                                                </a>
                                            @else
                                                <span class="text-muted">No file</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusMap = [
                                                    'pending' => ['badge bg-warning text-dark', 'bi-hourglass-split'],
                                                    'processing' => ['badge bg-info text-dark', 'bi-gear-fill'],
                                                    'resolved' => ['badge bg-success', 'bi-check-circle-fill'],
                                                    'reject' => ['badge bg-danger', 'bi-x-circle-fill'],
                                                    'closed' => ['badge bg-secondary', 'bi-lock-fill']
                                                ];
                                                [$statusClass, $statusIcon] = $statusMap[$msg->status] ?? ['badge bg-light text-dark', 'bi-question-circle-fill'];
                                            @endphp
                                            <span class="{{ $statusClass }}">
                                                <i class="bi {{ $statusIcon }} me-1"></i>
                                                {{ ucfirst($msg->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $msg->created_at->format('d M Y, H:i') }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-primary shadow-sm rounded-pill px-3" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#replyModal{{ $msg->id }}">
                                                <i class="bi bi-reply-fill me-1"></i> Reply / Update
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal -->
                                    <div class="modal fade" id="replyModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content rounded-4 shadow">
                                                <form action="{{ route('admin_complaint_update', $msg->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header bg-primary text-white rounded-top-4">
                                                        <h5 class="modal-title"><i class="bi bi-chat-left-text-fill me-2"></i> Reply to Support Message</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">User Message</label>
                                                            <p class="border rounded-3 p-3 bg-light">{{ $msg->message }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="reply{{ $msg->id }}" class="form-label fw-semibold">Your Reply</label>
                                                            <textarea name="reply" id="reply{{ $msg->id }}" class="form-control rounded-3 shadow-sm" rows="4">{{ old('reply', $msg->reply) }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="status{{ $msg->id }}" class="form-label fw-semibold">Status</label>
                                                            <select name="status" id="status{{ $msg->id }}" class="form-select rounded-3 shadow-sm">
                                                                <option value="pending" {{ $msg->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="processing" {{ $msg->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                                <option value="resolved" {{ $msg->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                                <option value="reject" {{ $msg->status == 'reject' ? 'selected' : '' }}>Reject</option>
                                                                <option value="closed" {{ $msg->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success rounded-pill px-4">
                                                            <i class="bi bi-save-fill me-1"></i> Save
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info shadow-sm border-0 rounded-3">
                        <i class="bi bi-info-circle-fill me-2"></i> No support messages found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



   

    </div>
</div>
<!--end page wrapper -->

@endsection
