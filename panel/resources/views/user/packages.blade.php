@extends('user.layouts.main')
@section('mains')
<style>
	input{
		border-width: 1px !important;
	}

	.input-group-text{

		border-width: 1px !important;

	}
	.amt-circle{
	    width: 130px;
	    height: 130px;
	    display: flex;
	    align-items: center;
	    justify-content: center;
	    color: #009d00a1;
	    background: #edffe9;
	    border-radius: 50%;
	    font-size: 40px;
	    font-weight: bold;
	}
	.circle-container{
	    background: #fffffff5;
	}
		
	.full-screen-cover{
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgb(0 0 0 / 44%);
        text-align: center;
        z-index: 1000;
    }
    
   	.full-screen-cover .inner-content{
   	    position: absolute;
   	    top: 50%;
   	    left: 50%;
   	    transform: translate(-50%, -50%);
   	    padding: 20px;
   	    display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        width: 100%;
       
   	}
   	.full-screen-cover .inner-content .message{
   	       font-size: 21px;
    color: #ffffff;
    font-weight: 500;
   	}
   	.full-screen-cover .inner-content .message-wait{
   	      font-size: 16px;
        color: #ffffff;
        font-weight: 400;
   	}

    .loader {
      width: 148px;
    aspect-ratio: 2;
    --_g: no-repeat radial-gradient(circle closest-side, #ffffff 90%, #38353500);
    background: var(--_g) 0% 50%, var(--_g) 50% 50%, var(--_g) 100% 50%;
    background-size: calc(100% / 3) 50%;
    animation: l3 1s infinite linear;
    margin-bottom: 22px;
    }
    @keyframes l3 {
        20%{background-position:0%   0%, 50%  50%,100%  50%}
        40%{background-position:0% 100%, 50%   0%,100%  50%}
        60%{background-position:0%  50%, 50% 100%,100%   0%}
        80%{background-position:0%  50%, 50%  50%,100% 100%}
}
</style>

    <!--start page wrapper -->     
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
                            <li class="breadcrumb-item active" aria-current="page">Package</li>
                        </ol>
                    </nav>
                </div>
                
                
                {{--<div class="ms-auto">
                <div class="card p-2 px-3 d-flex"> <span style="font-weight: 500">Saving wallet : {{ Helper::get_currency() }}{{ number_format(Auth::user()->saving_wallet, 2) }}</span></div>    
                </div>--}}
            </div>
            <!--end breadcrumb-->
		     
		      @if (session()->has('success'))
                    <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                        <div class="d-flex align-items-center">
                            <div class="font-35 text-white"><i class='bx bxs-message-square-check'></i>
                            </div>
                            <div class="ms-3">
                                 
                                <div class="text-white">{!!session()->get('success')!!}</div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif(session()->has('error'))
                <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="font-35 text-white"><i class='bx bxs-message-square-x'></i>
                        </div>
                        <div class="ms-3">
                             
                            <div class="text-white">{!!session()->get('error')!!}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
		     
	            <div id="pleaseWaitPopup" class="full-screen-cover">
                    <div class="inner-content">
                        <div class="loader"></div>
                        <div class="message">Transaction is under process.</div>
                        <div class="message-wait">Please Wait</div>
                    </div>
                </div>
		     
		   
		       <div class="container d-flex justify-content-center">
                <div class="row row-cols-1 row-cols-sm-1 row-cols-md-4 row-cols-lg-3 g-3 justify-content-center">
                    @foreach($packages as $package)
                        <div class="col w-100 m-5">
                            <div class="card ">
                                <div class="w-100 circle-container p-3 py-4 pb-1 d-flex align-items-center justify-content-center">
                                    <div class="amt-circle">{{ Helper::get_currency() }}{{ $package->cost }}</div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $package->name }}</h5>
                                    <p>Id Activation : <b>$50</b></p>
                                    <p>Registration fees : <b>$10</b></p>
                                    <div class="d-flex align-items-center justify-content-between w-100 px-2 mt-3">
                                        <b>Price</b>
                                        <b>{{ Helper::get_currency() }}{{ $package->cost }}</b>
                                    </div>
                                    @if(DB::table('user_package')->where('user_id', Auth::user()->id)->where('package_id', $package->id)->count() <= 0)
                                        <input type="hidden" value="{{$package->id}}" name="package_id"/>
                                        {{--<button class="btn btn-success mt-2 w-100 mb-1 buyPackageSaving" data-id="{{ $package->id }}" data-cost="{{ $package->cost }}">Buy Now</button>--}}
                                        <button class="btn btn-success mt-2 w-100 mb-1" onclick="buyPackage({{ $package->cost }})">Invest Now</button>
                                        <small class="w-100 text-center text-secondary mb-2">Metamask/Trust Wallet</small>
                                    @else
                                        <button disabled class="btn text-light btn-info mt-2 w-100 mb-2">Achieved</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

		    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/ethereum/web3.js@1.3.0/dist/web3.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    
    
    <script>
$(document).ready(function() {
    $('.buyPackageSaving').click(function() {
        let packageId = $(this).data('id');
        let cost = $(this).data('cost');
        let button = $(this);

        if(confirm('Are you sure you want to invest in this package?')) {
            $.ajax({
                url: "{{ route('activate_user_by_user') }}",  // 👈 backend route
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    package_id: packageId,
                    cost: cost
                },
                beforeSend: function() {
                    button.prop('disabled', true).text('Processing...');
                },
                success: function(response) {
                    if (response.success) {
                        alert('ID activation successful!');
                        button.removeClass('btn-success')
                              .addClass('btn-info text-light')
                              .text('Achieved');
                    } else {
                        alert(response.message || 'Something went wrong!');
                        button.prop('disabled', false).text('Buy Now');
                    }
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                    button.prop('disabled', false).text('Buy Now');
                }
            });
        }
    });
});
</script>
<script>
    
    async function buyPackage(packageAmount) {
        var tokenAmount = packageAmount;
        if (!packageAmount) {
            toastr.error('Please enter the package amount and token values.');
            return;
        }
    
        pleaseWaitPopup.style.display = 'block';
    
        let web3;
    
        if (typeof window.ethereum !== 'undefined') {
            web3 = new Web3(window.ethereum);
            try {
                await window.ethereum.enable();
            } catch (error) {
                console.error('User denied wallet access:', error);
                toastr.error('Wallet access denied.');
                pleaseWaitPopup.style.display = 'none';
                return;
            }
        } else if (typeof window.web3 !== 'undefined') {
            web3 = new Web3(window.web3.currentProvider);
        } else {
            alert("No wallet detected. Please use a compatible Ethereum wallet.");
            pleaseWaitPopup.style.display = 'none';
            return;
        }
    
        const chainId = await web3.eth.getChainId();
        if (chainId !== 56) {
            toastr.error('Please switch to the Binance Smart Chain network.');
            pleaseWaitPopup.style.display = 'none';
            return;
        }
    
        try {
            const accounts = await ethereum.request({ method: 'eth_requestAccounts' });
            const userWalletAddress = accounts[0];
            //const formWalletAddress = $("#wallet_address_input").val();
            const formWalletAddress = userWalletAddress;
    
            if (userWalletAddress.toLowerCase() !== formWalletAddress.toLowerCase()) {
                toastr.error("Wallet address does not match.");
                pleaseWaitPopup.style.display = 'none';
                return;
            }
    
          const tokenContractAddress = '0x55d398326f99059fF775485246999027B3197955';
          const recipientAddress = '0x7D45a0395DE5248F3bA00c311B3D778B441B1277'; 
          
           
           
          const tokenABI = [{"inputs":[],"payable":false,"stateMutability":"nonpayable","type":"constructor"},{"anonymous":false,"inputs":[{"indexed":true,"internalType":"address","name":"owner","type":"address"},{"indexed":true,"internalType":"address","name":"spender","type":"address"},{"indexed":false,"internalType":"uint256","name":"value","type":"uint256"}],"name":"Approval","type":"event"},{"anonymous":false,"inputs":[{"indexed":true,"internalType":"address","name":"previousOwner","type":"address"},{"indexed":true,"internalType":"address","name":"newOwner","type":"address"}],"name":"OwnershipTransferred","type":"event"},{"anonymous":false,"inputs":[{"indexed":true,"internalType":"address","name":"from","type":"address"},{"indexed":true,"internalType":"address","name":"to","type":"address"},{"indexed":false,"internalType":"uint256","name":"value","type":"uint256"}],"name":"Transfer","type":"event"},{"constant":true,"inputs":[],"name":"_decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":true,"inputs":[],"name":"_name","outputs":[{"internalType":"string","name":"","type":"string"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":true,"inputs":[],"name":"_symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":true,"inputs":[{"internalType":"address","name":"owner","type":"address"},{"internalType":"address","name":"spender","type":"address"}],"name":"allowance","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":false,"inputs":[{"internalType":"address","name":"spender","type":"address"},{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"approve","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":true,"inputs":[{"internalType":"address","name":"account","type":"address"}],"name":"balanceOf","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":false,"inputs":[{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"burn","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":true,"inputs":[],"name":"decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":false,"inputs":[{"internalType":"address","name":"spender","type":"address"},{"internalType":"uint256","name":"subtractedValue","type":"uint256"}],"name":"decreaseAllowance","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":true,"inputs":[],"name":"getOwner","outputs":[{"internalType":"address","name":"","type":"address"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":false,"inputs":[{"internalType":"address","name":"spender","type":"address"},{"internalType":"uint256","name":"addedValue","type":"uint256"}],"name":"increaseAllowance","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":false,"inputs":[{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"mint","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":true,"inputs":[],"name":"name","outputs":[{"internalType":"string","name":"","type":"string"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":true,"inputs":[],"name":"owner","outputs":[{"internalType":"address","name":"","type":"address"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":false,"inputs":[],"name":"renounceOwnership","outputs":[],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":true,"inputs":[],"name":"symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":true,"inputs":[],"name":"totalSupply","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"payable":false,"stateMutability":"view","type":"function"},{"constant":false,"inputs":[{"internalType":"address","name":"recipient","type":"address"},{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"transfer","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":false,"inputs":[{"internalType":"address","name":"sender","type":"address"},{"internalType":"address","name":"recipient","type":"address"},{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"transferFrom","outputs":[{"internalType":"bool","name":"","type":"bool"}],"payable":false,"stateMutability":"nonpayable","type":"function"},{"constant":false,"inputs":[{"internalType":"address","name":"newOwner","type":"address"}],"name":"transferOwnership","outputs":[],"payable":false,"stateMutability":"nonpayable","type":"function"}];
            const contract = new web3.eth.Contract(tokenABI, tokenContractAddress);
    
            tokenAmount = tokenAmount + "";
            const tokenAmountInWei = web3.utils.toWei(tokenAmount, 'ether');
            const gasLimit = await contract.methods.transfer(recipientAddress, tokenAmountInWei).estimateGas({ from: userWalletAddress });
            const gasPrice = await web3.eth.getGasPrice();  // You can adjust this dynamically
    
            
            const receipt =  await contract.methods.transfer(recipientAddress, tokenAmountInWei)
            .send({
                from: userWalletAddress,
                gasPrice: gasPrice, 
                gas: gasLimit  
            });
            
            const transactionHash = receipt.transactionHash;
            console.log('Transaction Hash:', transactionHash);
            
            var formdata = new FormData();
    
            formdata.append('package_amount', packageAmount);
            formdata.append('transaction_hash', transactionHash);
            formdata.append('wallet_address', formWalletAddress.toLowerCase());
            formdata.append('ert_token', tokenAmount);
            formdata.append('type', 'user_update');
            
            //formdata.append('package_amount', 60);
            //formdata.append('transaction_hash', '0xtransactionHash');
            //formdata.append('wallet_address', '0hjjjjjjjjjjjjjjjjjjjjjjjj');
            //formdata.append('ert_token', 1000);
            //formdata.append('type', 'user_update');
            
    
            fetch('{{ route("activate_user_crypto") }}', {
                method: 'POST',
                headers: {
                    'x-csrf-token': "{{ csrf_token() }}"
                },
                body: formdata
            })
            .then(response => response.json())
            .then(data => {
        
                toastr.success("Transaction successful with reduced gas fees! wait for redirect!");
                pleaseWaitPopup.style.display = 'none';
              
             
                 setTimeout(function(){
                	location.href = "/user/dashboard";
                }, 1300);
    
    
            })
            .catch(error => {
                console.error('Error:', error);
            });
    
            
    
        } catch (error) {
            console.error('Transaction failed with error:', error);
            toastr.error("Transaction failed: " + error.message);
        } finally {
            pleaseWaitPopup.style.display = 'none';
        }
    }
    
 </script> 
                        
@endsection
