@extends('user.layouts.main')
@section('mains')
<style>
    .withdrawal-container {
        display: flex;
        justify-content: space-between;
        /*align-items: center;*/
    }
    .withdrawal-text {
        color: green;
        margin: 0;
    }
    #error_amount {
        margin-left: auto;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Dashboard</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo 'Withdrawal Request'; ?>
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <h6 class="mb-0 text-uppercase" style='float:right;'> <a href="{{route('withdrawl_history')}}" class='badge bg-info'>Withdrawal History</a></h6>
            </div>
        </div>
        <hr />
        <div class="card">
            <div class="card-body p-4">
                <div class="form-body ">
                    @if (session()->has('success'))
                        <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class='bx bxs-message-square-check'></i></div>
                                <div class="ms-3">
                                    <div class="text-white">{!!session()->get('success')!!}</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @elseif(session()->has('error'))
                        <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                            <div class=" ">
                                <div class="font-20 text-white"><i class='bx bxs-message-square-x' style='display:contents; !important'></i>
                                    <span style='font-size:16px;'>&nbsp;{!!session()->get('error')!!}</span>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div> 
                    @else 
                        @if(Auth::user()->block_withdrawl_wallet==1)
                        <span class="btn btn-danger mb-3">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill text-warning" viewBox="0 0 16 16"><path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                            </svg>
                            {{'Your withdrawal wallet is temporarily blocked by admin'}} @endif
                        </span>
                        @endif
                        @php
                            $id=Auth::user()->id;
                            $total_amount=DB::table('income_history')->where('received_user',$id)->where('credit_debit','credit')->sum('amount');
                        @endphp
                        <form action="{{ route('withdrawl_income1') }}" method="POST" enctype="multipart/form-data" id="target">
                            @csrf
                            <input type="hidden" value="withdrawl_request" name="tbname" />
                            <div class="withdrawal-container text-end">
                                <h6 class="withdrawal-text">Withdrawal Request</h6>
                                <div id="direct-wallet">
                                    <h6 class="withdrawal-text">
                                        Wallet Balance - {{ Helper::get_currency() }} {{ Auth::user()->withdrawl_wallet }}
                                    </h6>
                                </div>
                                <div id="team-wallet" style="display: none;">
                                    <h6 class="withdrawal-text">
                                        Team Wallet Balance - {{ Helper::get_currency() }} {{ Auth::user()->incentive_wallet }}
                                    </h6>
                                </div>
                            </div>
                            <span id="show_dmount"></span>
                            <hr>
                            <div class="border p-4 rounded">
                                <div class="row g-6">
                                    <div class="col-md-6"> 
    									<label for="input9" class="form-label">Wallet</label>
    									<select id="wallet-select" class="form-select" name="wallet" required>
    										<option value="withdrawal_wallet" selected >Withdrawal Wallet</option>
    										<!--<option value="incentive_wallet">Team Wallet</option>-->
    									</select> 
    									@error('wallet')
                                        <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6"> 
    									<label for="currency-select" class="form-label">Currency</label>
    									<select id="currency-select" class="form-select" name="currency" required>
    										<!--<option value="" selected="">Choose...</option>-->
    										<!--<option value="inr"> ₹ INR  </option>-->
    										<option value="dollar" selected> BEP20 </option> 
    									</select> 
    									@error('currency')
                                        <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label for="amount" class="form-label" style="display:flex;">Withdrawal Amount: &nbsp;<div id="total_amt"></div></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent"><i
                                                    class='lni lni-dollar'></i></span>
                                            <input type="number" min="10" class="form-control" name="amount" id="amount" placeholder="ENTER AMOUNT" required />
                                        </div>
                                        @error('amount')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                        <span id="error_amount"></span>
                                    </div>
                                    <div class="col-md-6 mt-3" id='transaction'>
                                        <label for="transaction_password" class="form-label">Transaction Password:</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent"><i class="lni lni-eye"></i></span>
                                            <input type="password" maxlength="6" class="form-control" name="transaction_password" id="transaction_password" placeholder="ENTER TRANSACTION PASSWORD" required />
                                        </div>
                                        @error('transaction_password')
                                        <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            </br>
                            <div>
                                <input type="hidden" value="" name="status" id="status">
                                <input type="hidden" value="{{Auth::user()->id}}" name="userid">
                                <div class="d-flex" style='float:right'>
                                    <button type="submit" name="submit" id="btnx" class="btn btn-success">Request Now</button>
                                </div>
                                <div class="d-flex" style='float:right' id="dates"></div>
                            </div>
                        </form>
                  
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script>
$(document).ready(function() {
    function checkButtonVisibility() {
        var today = new Date();
        var day = today.getDate();  
        var month = today.getMonth() + 1; 
        var year = today.getFullYear();  
  
        var formattedDate = `${String(day).padStart(2, '0')}-${String(month).padStart(2, '0')}-${year}`;

        var selectedWallet = $('#wallet-select').val();
 
        if (selectedWallet === 'withdrawal_wallet') {
              $('#show_mount').html({{Auth::user()->withdrawl_wallet}})
        } else {
            
            $('#show_mount').html({{Auth::user()->incentive_wallet}})
            $('#btnx').show();
            $('#dates').empty();
        }
            
        }
    }

    function updateAmountDisplay() {
        $('#amount').on('input', function() {
        var selectedCurrency = $('#currency-select').val();
       
        var amountInput = $('#amount').val();
        console.log(amountInput);
        console.log(selectedCurrency);
        if (selectedCurrency === 'dollar' ){ 
            $('#total_amt').html(`<span style="color:red;">$  ${amountInput}  Dollar</span>`); 
        } else {
            var dollar_amt=amountInput*90;
            $('#total_amt').html(`<span style="color:red;">₹ ${dollar_amt}  Inr</span>`);
        }
        
        
    });    
    }
    
    checkButtonVisibility();
    
    $('#wallet-select').change(function() {
        checkButtonVisibility();
        
    });

    $('#currency-select').change(function() {
        updateAmountDisplay();
    });
     
});
</script>

<script>
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

// Optional: Disable some dev tools shortcuts
document.onkeydown = function(e) {
    if (e.key === "F12" || 
        (e.ctrlKey && e.shiftKey && (e.key === "I" || e.key === "J" || e.key === "C")) || 
        (e.ctrlKey && e.key === "U")) {
        return false;
    }
};
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const walletSelect = document.getElementById('wallet-select');
        const directWallet = document.getElementById('direct-wallet');
        const teamWallet = document.getElementById('team-wallet');

        function toggleWalletDisplay() {
            const selectedWallet = walletSelect.value;
            if (selectedWallet === 'Withdrawal_wallet') {
                directWallet.style.display = 'block';
                teamWallet.style.display = 'none';
            } else if (selectedWallet === 'incentive_wallet') {
                directWallet.style.display = 'none';
                teamWallet.style.display = 'block';
            }
        }

        // Initial check on page load
        toggleWalletDisplay();

        // Listen for changes
        walletSelect.addEventListener('change', toggleWalletDisplay);
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const walletSelect = document.getElementById('wallet-select');
    const amountInput = document.getElementById('amount');
    const errorAmount = document.getElementById('error_amount');
    const submitBtn = document.getElementById('btnx');

    function validateAmount() {
        const wallet = walletSelect.value;
        const amount = parseFloat(amountInput.value);

        if (wallet === 'incentive_wallet') {
            if (amount % 20 !== 0) {
                errorAmount.innerHTML = "<span style='color:red;'>Amount must be a multiple of $20</span>";
                submitBtn.disabled = true;
            } else {
                errorAmount.innerHTML = "";
                submitBtn.disabled = false;
            }
        } else {
            errorAmount.innerHTML = "";
            submitBtn.disabled = false;
        }
    }

    // Run validation when user types amount or changes wallet
    amountInput.addEventListener('input', validateAmount);
    walletSelect.addEventListener('change', validateAmount);
});
</script>

@endsection
