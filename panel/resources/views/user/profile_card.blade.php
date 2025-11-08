@extends('user.layouts.main')
@section('mains')





@php
    $userid= Auth::user()->userid;
    $detail = DB::table('user')->where('userid',$userid)->get();
    $rank=DB::table('rank_achivers')->where('userid',$userid)->orderBy('id', 'DESC')->get();
    $business_setup=DB::table('business_setup')->first();
 
@endphp

<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">User Profile</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">User Profile </li>
                    </ol>
                </nav>
            </div>

        </div>


        <div class="container mt-4">
            <div class="row">
                <div class="col-md-4">
                    
<div class="card shadow rounded-4 overflow-hidden" style="max-width: 700px; margin: auto;">
    <!-- Banner -->
    <div class="position-relative" style="height: 140px; background: linear-gradient(to right, #7f3ff7, #5e30db);">
        <!--<img src="{{ Storage::url('app/logo/').DB::table('business_setup')->first()->logo }}" alt="pattern" class="w-100 h-100 object-fit-cover opacity-25 position-absolute top-0 start-0">-->
        
        <!-- Profile Image -->
        <div class="position-absolute" style="left: 30px; bottom: -50px;">
            						     @if(!empty(Auth::user()->image))

            <img src="{{ Storage::url('app/profileupload/').Auth::user()->image }}"
                 class="rounded-circle border border-white shadow" alt="user"
                 style="width: 100px; height: 100px; object-fit: cover;">
                  @else
                                     <img src="{{asset('/assets/images/avatars/default_user.png')}}" class="user-img" alt="user avatar" style="width: 100px; height: 100px; object-fit: cover;">
                                     @endif
        </div>
    </div>

    <!-- User Info -->
    <div class="card-body mt-5 pt-4 pb-3">
        <h4 class="fw-bold mb-0">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h4>
<span class="badge text-white fw-semibold" style="background: linear-gradient(to right, #7f3ff7, #5e30db); padding: 6px 12px; border-radius: 1rem;">
    {{ Auth::user()->userid }}
</span>
        <div class="d-flex align-items-center text-muted small mb-1 mt-3">
            <div class="me-3"><i class="bi bi-geo-alt-fill me-1"></i><b>Activate Date:</b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ $userPackage->singup_time ?? 'Not Activated' }}</div>
        </div>
        <div class="d-flex align-items-center text-muted small mb-3">
            <div class="me-3"><i class="bi bi-geo-alt-fill me-1"></i><b>Since Date:</b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->created_at->format('d M Y') }}</div>
        </div>
    </div>
</div>
<div class="card shadow rounded-4 overflow-hidden" style="max-width: 700px; margin-top:10px;">
    <!-- User Info -->
    <div class="card-body pb-3">
       {{-- <h4 class="fw-bold mb-0">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h4>
<span class="badge text-white fw-semibold" style="background: linear-gradient(to right, #7f3ff7, #5e30db); padding: 6px 12px; border-radius: 1rem;">
    {{ Auth::user()->userid }}
</span> --}}
        <div class="d-flex align-items-center text-muted small mb-1 mt-3">
            <div class="me-1"><i class="bi bi-geo-alt-fill me-1"></i><b>Email ID:</b></b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->email  }}</div>
        </div>
        <div class="d-flex align-items-center text-muted small mb-1">
            <div class="me-1"><i class="bi bi-geo-alt-fill me-1"></i><b>Contact :</b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->contact }}</div>
        </div>
        <div class="d-flex align-items-center text-muted small mb-1">
            <div class="me-1"><i class="bi bi-geo-alt-fill me-1"></i><b>City :</b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->city }}</div>
        </div>
        <div class="d-flex align-items-center text-muted small mb-1">
            <div class="me-1"><i class="bi bi-geo-alt-fill me-1"></i> <b>State : </b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->state }}</div>
        </div>
        <div class="d-flex align-items-center text-muted small mb-1">
            <div class="me-1"><i class="bi bi-geo-alt-fill me-1"></i><b>Country :</b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->country }}</div>
        </div>
        <div class="d-flex align-items-center text-muted small mb-1">
            <div class="me-1"><i class="bi bi-geo-alt-fill me-1"></i><b>Pincode :</b></div>
            <div><i class="bi bi-pin-map-fill me-1"></i>{{ Auth::user()->zip }}</div>
        </div>
    </div>
</div>
                </div>


                <!-- Right Content - Profile Details -->
                <div class="col-lg-8">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

        <div class="btn-group flex-wrap" role="group" aria-label="Profile Action Buttons">
            <button onclick="showSection('edit')" class="btn btn-outline-info btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Edit Profile
            </button>
              <button onclick="showSection('password')" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-shield-lock me-1"></i> Update Password
            </button>
            <button onclick="showSection('bank')" class="btn btn-outline-info btn-sm">
                <i class="bi bi-bank me-1"></i> Update Transaction Password
            </button>
          <button onclick="showSection('usdt')" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-bank me-1"></i> Add Beneficiary
            </button>
        </div>
    </div>
</div>

                    <!-- Edit Profile Section -->
<div id="edit-section" class="card border-0 shadow-lg rounded-4 p-4 bg-white" style="display: block;">
    <div class="card-body">
        <h5 class="card-title mb-4 pb-2 border-bottom text-primary fw-semibold fs-4 d-flex">
            <i class="bx bxs-edit-alt me-2 fs-5"></i> Edit Profile
        </h5>

        <form action="{{route('profile_updates')}}" method="POST" enctype="multipart/form-data">
            @csrf
                        <input type="hidden" name="tab" value="edit">

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">USER NAME<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-user'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->first_name }}" name="first_name" id="first_name" placeholder="Enter Username" required />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">SUR NAME<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-user'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->last_name }}" name="last_name" id="last_name" placeholder="SURNAME" required />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">EMAIL<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-envelope'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->email }}" name="email" id="email" placeholder="Enter EMAIL" required />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">CONTACT<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-phone'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->contact }}" name="contact" id="contact" placeholder="Enter CONTACT" required />
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">ADDRESS<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-city'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->address }}" name="address" id="address" placeholder="Enter ADDRESS" required />
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">CITY<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-city'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->city }}" name="city" id="city" placeholder="Enter CITY" required />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">STATE</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-map'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->state }}" name="state" id="state" placeholder="Enter STATE" />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">COUNTRY<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-flag'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->country }}" name="country" id="country" placeholder="Enter COUNTRY" required />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">PIN CODE</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-pin'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->zip }}" name="zip" id="zip" placeholder="Enter ZIP" />
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">AADHAAR NUMBER</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="lni lni-star"></i></span>
                        <input type="number" class="form-control border-start-0" value="{{ Auth::user()->aadhar_no }}" name="aadhar_no" id="aadhar_no" placeholder="Enter Aadhar No" required />
                    </div>
                </div>

               
                <div class="col-md-6">
                    <label class="form-label">PROFILE PHOTO</label>
                    <div class="input-group">
                        <input type="file" class="form-control border-start-0" name="file" id="Uimage" placeholder="Upload Profile" />
                        @error('file')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <img id="img" src="{{ Storage::url('app/profileupload/') . Auth::user()->image }}" class="img-thumbnail border border-secondary" style="width: 100px; height: 100px;">
                        </div>
                      <div id="Idiv" class="col-md-6" style="display: none;">
                            <img id="Simage" src="" alt="nothing uploaded..." class="img-thumbnail border border-secondary" style="width: 100px; height: 100px;">
                        </div>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success px-4 py-2 rounded-pill shadow-sm">
                        <i class="bx bx-check-circle me-1"></i> Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


<!-- Bank Details Section -->
<div id="bank-section" class="card border-0 shadow-lg rounded-4 p-4 bg-white" style="display: none;">
    <div class="card-body">
        <h5 class="card-title mb-4 pb-2 border-bottom text-primary fw-semibold fs-4 d-flex align-items-center">
            <i class="bx bxs-key me-2 fs-5"></i> Update Transaction Password
        </h5>

        <form method="POST" action="{{ route('profile.transaction_password') }}">
            @csrf
            <input type="hidden" name="tab" value="bank"> 

            <div class="row g-4">
                <div class="col-sm-4">
                    <label class="form-label">Old Transaction Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="old_transaction_password" id="old_transaction_password" placeholder="Enter Old Password" />
                    </div>
                    @error('old_transaction_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-sm-4">
                    <label class="form-label">New Transaction Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="new_transaction_password" id="new_transaction_password" placeholder="Enter New Password" />
                    </div>
                    @error('new_transaction_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-sm-4">
                    <label class="form-label">Confirm Transaction Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="confirm_transaction_password" id="confirm_transaction_password" placeholder="Enter Confirm Password" />
                    </div>
                    @error('confirm_transaction_password')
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

<!-- Update Password Section -->
<div id="password-section" class="card border-0 shadow-lg rounded-4 p-4 bg-white" style="display: none;">
    <div class="card-body">
        <h5 class="card-title mb-4 pb-2 border-bottom text-primary fw-semibold fs-4 d-flex align-items-center">
            <i class="bx bxs-key me-2 fs-5"></i> Update Password
        </h5>

        <form action="{{route('password.update')}}" method="POST" enctype="multipart/form-data">
            @csrf
            
                        <input type="hidden" name="tab" value="password">

            <div class="row g-4">
                <div class="col-sm-4">
                    <label class="form-label">Old Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="old_password" id="old_password" placeholder="Enter Old Password" />
                    </div>
                    @error('old_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-sm-4">
                    <label class="form-label">New Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="new_password" id="new_password" placeholder="Enter New Password" />
                    </div>
                    @error('new_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-sm-4">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-lock'></i></span>
                        <input type="password" class="form-control border-start-0" name="confirm_password" id="confirm_password" placeholder="Enter Confirm Password" />
                    </div>
                    @error('confirm_password')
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
<!--Add usdt section-->
<div id="usdt-section" class="card border-0 shadow-lg rounded-4 p-4 bg-white" style="display: none;">
    <div class="card-body">
        <h5 class="card-title mb-4 pb-2 border-bottom text-primary fw-semibold fs-4 d-flex align-items-center">
            <i class="bx bxs-key me-2 fs-5"></i>Add Beneficiary Address
        </h5>

        <form action="{{route('usdt.add')}}" method="POST" enctype="multipart/form-data">
            @csrf
            
                        

            <div class="row g-4">
              <div class="col-md-12 mb-2">
                    <label class="form-label">BNB20 Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class='bx bxs-bank'></i></span>
                        <input type="text" class="form-control border-start-0" value="{{ Auth::user()->tron_address }}" name="tron_address" id="usdt_address" placeholder="USDT Address"
                            @if(!empty(Auth::user()->tron_address)) readonly @endif />
                    </div>
                </div>


                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-success px-4 py-2 rounded-pill shadow-sm"  {{ !empty(Auth::user()->tron_address) ? 'disabled' : '' }}>
                 
                        <i class="bx bx-check-circle me-1"></i> Add 
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
<!-- Toggle Script -->
<script>
    function showSection(section) {
        document.getElementById('edit-section').style.display = 'none';
        document.getElementById('bank-section').style.display = 'none';
        document.getElementById('password-section').style.display = 'none';
        document.getElementById('usdt-section').style.display = 'none';

        document.getElementById(section + '-section').style.display = 'block';
    }
</script>


<!-- JavaScript for Toggling -->
<script>
    function showSection(section) {
        const sections = ['edit', 'bank', 'password' ,'usdt'];
        sections.forEach(id => {
            document.getElementById(id + '-section').style.display = (id === section) ? 'block' : 'none';
        });
    }
</script>



<script>
    document.getElementById("cp_btn").addEventListener("click", copy_password);

    function copy_password() {
        var copyText = document.getElementById("pwd_spn");
        var textArea = document.createElement("textarea");
        textArea.value = copyText.textContent;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand("Copy");
        textArea.remove();
        $('#copy_refreal').removeClass('hidden');
        $('#copy_refreal').addClass('show');
        setTimeout(function () {
            $('#copy_refreal').removeClass('show');
            $('#copy_refreal').addClass('hidden');

        }, 2000)
    }
</script>
  <script>
        function showSection(section) {
            const sections = ['edit', 'password', 'bank' ,'usdt'];
            sections.forEach(id => {
                const sec = document.getElementById(id + '-section');
                sec.style.display = (id === section) ? 'block' : 'none';
            });

            // Highlight tab button
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            const buttons = {
                edit: 0,
                password: 1,
                bank: 2
            };
            document.querySelectorAll('.tab-button')[buttons[section]].classList.add('active');
        }

        // On page load, restore tab if error occurred
        window.onload = function () {
            let activeTab = @json(old('tab', 'edit')); // default to edit tab
            showSection(activeTab);
        };
    </script>

<script>
    document.getElementById('Uimage').addEventListener('change', function (event) {
        const fileInput = event.target;
        const previewImg = document.getElementById('Simage');
        const previewDiv = document.getElementById('Idiv');
        const file = fileInput.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.alt = "Selected Image Preview";
                previewDiv.style.display = 'block'; 
            };

            reader.readAsDataURL(file);
        } else {
            previewImg.src = '';
            previewImg.alt = 'No image selected';
            previewDiv.style.display = 'none'; 
        }
    });
</script>


@endsection