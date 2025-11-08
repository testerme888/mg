@extends('user.layouts.main')
@section('mains')
<style>
    input { border-width: 1px !important; }
    .full-screen-cover {
        display: none;
        position: fixed; top: 0; left: 0; height: 100%; width: 100%;
        background-color: rgba(0,0,0,0.5);
        z-index: 1000; text-align: center;
    }
    .inner-content {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
        color: white; font-weight: 500;
    }
</style>

<div class="page-wrapper">
    <div class="page-content">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Dashboard</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Team Activation</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body p-4">
                @if (session()->has('success')) 
                    <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2"> 
                        <div class="d-flex align-items-center"> 
                            <div class="font-35 text-white"><i class='bx bxs-message-square-check'></i></div> 
                            <div class="ms-3 text-white">{!! session()->get('success') !!}</div> 
                        </div> 
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button> 
                    </div> 
                @elseif (session()->has('error')) 
                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2"> 
                        <div class="d-flex align-items-center">
                             <div class="font-35 text-white"><i class='bx bxs-message-square-x'></i></div> 
                             <div class="ms-3 text-white">{!! session()->get('error') !!}</div>
                        </div> 
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button> 
                    </div> 
                @endif
                 <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap"> <h6 class="fw-semibold mb-0">Team User Activation</h6> <h6 class="text-success mb-0"> Balance: <span class="fw-bold">${{ Auth::user()->saving_wallet ?? 0 }}</span> </h6> </div> 
                <hr>
                <form action="{{ route('team_invest_amount') }}" method="POST" id="activateForm">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Enter User ID</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="lni lni-user"></i></span>
                            <input type="text" class="form-control" id="receiver_id" name="user_id" placeholder="Enter User ID" oninput="getUser()" required>
                        </div>
                        <small class="useridlabel text-success fw-semibold"></small>
                        <small class="useriderror text-danger fw-semibold"></small>
                        <input type="hidden" name="activation_id" id="receiver_id1">
                        <input type="hidden" name="activated_by" value="{{ Auth::user()->id }}">
                        <input type="hidden" name="amount" value="60">
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-5 py-2 rounded-pill" id="activateBtn" disabled>
                            <i class="lni lni-checkmark-circle me-2"></i> Activate ($60)
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function getUser() {
    $("#activateBtn").attr("disabled", true);
    $(".useridlabel").text("");
    $(".useriderror").text("");
    const userid = $("#receiver_id").val().trim();
    if (!userid) return;

    $.ajax({
        url: "{{ route('team_activate_userrs') }}",
        type: "POST",
        data: { userid: userid, _token: '{{ csrf_token() }}' },
        dataType: 'json',
        success: function(result) {
            $(".useridlabel").empty();
            $(".useriderror").empty();

            if (result.error) {
                let msg = "";
                switch(result.error) {
                    case 'self_activation': msg = "You cannot activate yourself."; break;
                    case 'not_in_team': msg = "This user is not in your team."; break;
                    case 'not_found': msg = "User not found."; break;
                    case 'already_active': msg = "This user is already active."; break;
                    default: msg = "Something went wrong.";
                }
                $(".useriderror").text(msg);
                return;
            }

            if (result && result.length > 0) {
                $(".useridlabel").html(result[0].first_name + " " + result[0].last_name);
                $("#receiver_id1").val(result[0].id);
                $("#activateBtn").removeAttr("disabled");
            } else {
                $(".useriderror").text("Invalid response.");
            }
        },
        error: function() {
            $(".useriderror").text("Error fetching user details.");
        }
    });
}
</script>
@endsection
