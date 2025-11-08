@extends('superadmin.layouts.main')
@section('pageTitle', 'SUPER ADMIN')
@section('mains')
 <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Dashboard</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Update Global Password</li>
                        </ol>
                    </nav>
                </div>
            </div>
                  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
             <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-4 pb-2 border-bottom text-primary fw-semibold fs-4 d-flex align-items-center">
                        <i class="bx bxs-key me-2 fs-5"></i> Update Global Password
                    </h5>
                </div>
               <div class="card-body">
<form action="{{ route('post_update_global_password') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
                        <input type="hidden" name="tab" value="password">

            <div class="row g-4">
                <div class="col-sm-4">
                    <label class="form-label">Global Old Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="global_old_password" id="global_old_password" placeholder="Enter Old Global Password" />
                    </div>
                    @error('global_old_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-sm-4">
                    <label class="form-label">Global New Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="global_new_password" id="global_new_password" placeholder="Enter New Global Password" />
                    </div>
                    @error('global_new_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-sm-4">
                    <label class="form-label">Global Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="global_confirm_password" id="global_confirm_password" placeholder="Enter Confirm Global Password" />
                    </div>
                    @error('global_confirm_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-success px-4 py-2 rounded-pill shadow-sm">
                        <i class="bx bx-check-circle me-1"></i> Update
                    </button>
                </div>
            </div>
        </form>
               </div>
            </div>

            
        </div>
</div>

<script>
document.addEventListener('contextmenu', function (e) {
    e.preventDefault();
}, false);

document.addEventListener('keydown', function (e) {
    if (
        e.key === "F12" ||
        (e.ctrlKey && e.shiftKey && ['I', 'C', 'J'].includes(e.key)) ||
        (e.ctrlKey && e.key === 'U')
    ) {
        e.preventDefault();
    }
});
</script>
@endsection
