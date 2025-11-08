@extends('user.layouts.main')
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
            <div class="breadcrumb-title pe-3 text-primary fw-bold">Dashboard</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Support</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Breadcrumb -->

        @foreach($result as $res)
        <!-- Support Form -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h5 class="card-title text-primary fw-bold">
                            <i class="bi bi-life-preserver me-1"></i> Submit a Support Request
                        </h5>
                        <hr class="mt-2">

                        <!-- Flash Messages -->
                        <!--@if(session('success'))-->
                        <!--    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">-->
                        <!--        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}-->
                        <!--        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>-->
                        <!--    </div>-->
                        <!--@endif-->

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

@if(session('success'))
    <script>
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
@endif


                        <form action="{{ route('support.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="message" class="form-label fw-semibold">Your Message</label>
                                <textarea name="message" id="message" class="form-control rounded-3 shadow-sm" rows="4" placeholder="Write your message..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="file" class="form-label fw-semibold">Attach a File (Optional)</label>
                                <input type="file" name="file" id="file" class="form-control rounded-3 shadow-sm" accept=".jpg,.png,.pdf,.doc,.docx">
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                    <i class="bi bi-send-fill me-1"></i> Send Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message History -->
        <div class="row justify-content-center mt-4">
            <div class="col-md-12">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-clock-history me-1 text-primary"></i> Support Message History
                        </h5>
                        <hr class="mt-2">

                        @if($supportMessages->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle shadow-sm rounded-3">
                                    <thead class="table-light">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Message</th>
                                            <th>File</th>
                                            <th>Status</th>
                                            <th>Admin Reply</th>
                                            <th>Sent At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($supportMessages as $index => $msg)
                                        <tr class="text-center">
                                            <td>{{ $index + 1 }}</td>
                                            <td class="text-center">{{ Str::limit($msg->message, 80) }}</td>
                                            <td>
                                                @if($msg->file_path)
                                                    <a href="{{ url('storage/app/public/' . $msg->file_path)}}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                                        <i class="bi bi-paperclip"></i> View
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $statusClass = match($msg->status) {
                                                        'pending' => 'badge bg-warning text-dark',
                                                        'processing' => 'badge bg-info text-dark',
                                                        'resolved' => 'badge bg-success',
                                                        'reject' => 'badge bg-secondary',
                                                        default => 'badge bg-light text-dark'
                                                    };
                                                @endphp
                                                <span class="{{ $statusClass }} px-3 py-2 rounded-pill">{{ ucfirst($msg->status) }}</span>
                                            </td>
                                            <td>{{ $msg->reply ?? 'Your issue has been received. Our support team will resolve it shortly' }}</td>
                                            <td>{{ $msg->created_at->format('d M Y, H:i') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info mt-3 shadow-sm">
                                <i class="bi bi-info-circle me-2"></i> No support messages found.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "{{ session('success') }}",
        showConfirmButton: true,
        confirmButtonColor: '#3085d6'
    });
</script>
@endif

<!--end page wrapper -->

@endsection
