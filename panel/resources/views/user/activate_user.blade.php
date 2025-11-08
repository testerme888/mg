@extends('user.layouts.main')
@section('mains')
<style>
    input {
        border-width: 1px !important;
    }
    .input-group-text {
        border-width: 1px !important;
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


	.totalAmountCard{
	        background: #d4ffd4 !important;
            color: green;
            border: 2px solid #0080002e !important;
            box-shadow: none !important;
            width: fit-content;
	}
</style>

<!-- Start page wrapper -->     
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Dashboard</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Invest Amount</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End breadcrumb -->
        <div id="pleaseWaitPopup" class="full-screen-cover">
            <div class="inner-content">
                <div class="loader"></div>
                <div class="message">Transaction is under process.</div>
                <div class="message-wait">Please Wait</div>
            </div>
        </div>
        @if(!DB::table('user_package')->where('user_id', Auth::id())->exists())
            <div class="card" style="background: transparent; box-shadow: none">
                <div class="card-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class='bx bxs-message-square-check'></i></div>
                                <div class="ms-3">
                                    <div class="text-white">{!! session()->get('success') !!}</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @elseif (session()->has('error'))
                        <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class='bx bxs-message-square-x'></i></div>
                                <div class="ms-3">
                                    <div class="text-white">{!! session()->get('error') !!}</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="form-body">
                            <form action="{{ route('activate_user_by_user') }}" method="POST" id="target">
                                @csrf 
                            <div class="row g-6">
                                <div class="col-md-3"></div>
                                <div class="col-md-6 card p-4 shadow  px-4">
                                    <div class="d-flex flex-column flex-md-row justify-content-between">
                                        <div class="fs-4 fw-bold flex-sm-col">Package activation</div>
                                        <div class="card p-2 px-3 d-flex flex-row me-1 totalAmountCard" >
                                              <strong> Activation Wallet : </strong> 
                                              <div>&nbsp; {{Helper::get_currency()}} {{ Auth::user()->saving_wallet }} </div>
                                        </div>
                                    </div>
                                    <div class='row mb-3'>
    								    <label for="defaultFormControlInput" class="form-label">Investment Amount</label> 
    									<select class="form-select select-amount-to-pay" id="single-select-field" data-placeholder="Choose Amount" name='amount'>
    										@php
    										    $package=DB::table("package")->get();
    										    $num=10000;
    										@endphp
    										@foreach($package as $packages)
    										  	<option value="{{$packages->cost}}">{{$packages->name}}  ➜  {{Helper::get_currency()}}{{$packages->cost}}</option>
    										@endforeach
    									</select>
                                         @error('amount')
                                            <br><span class='text text-danger'>{{ $message }}</span>
                                        @enderror
                                    </div> 
                                    <div class="d-flex justify-content-center">
                                        <button type="button" class="btn btn-success my-3 me-2" onclick="buyPackage({{ $package[0]->cost }})" >From Wallet</button>
                                        <button type="submit"  class="btn btn-primary my-3 me-3">Fund Fund</button>
                                    </div>
                                    
                                    {{--<div class="d-flex justify-content-center">
                                        <button type="submit"  class="btn btn-success my-3 me-2">Fund Fund</button>
                                        <button type="button"  class="btn btn-primary my-3 me-3" id="investBtn">From Wallet</button>
                                        <button type="submit"  class="btn btn-success my-3">Buy Package</button>
                                    </div>--}}
                                    <div class="text-center" id="show_wallet"></div>
                                </div>
                                <div class="col-md-3"></div>
                            </div>
                       </form>
                    </div>
                </div>
            </div>
        @else
            <div class="card" style="background: transparent; box-shadow: none">
                <div class="card-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class='bx bxs-message-square-check'></i></div>
                                <div class="ms-3">
                                    <div class="text-white">{!! session()->get('success') !!}</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @elseif (session()->has('error'))
                        <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class='bx bxs-message-square-x'></i></div>
                                <div class="ms-3">
                                    <div class="text-white">{!! session()->get('error') !!}</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="form-body">
                        <div class="row g-6">
                            <div class="col-md-3"></div>
                            <div class="col-md-6 card p-4 shadow  px-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between"></div>
                                <div class="d-flex w-100 align-items-center justify-content-center my-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128"><path fill="#ffc107" d="M7.45 123.27c2.27 2.46 11.62-1.83 19-5.27c5.53-2.57 27.66-11.65 38.66-16.36c2.97-1.27 7.29-2.93 10.4-7.02c2.76-3.64 10.08-19.1-4.66-34.76c-14.96-15.9-30.37-11.51-36.13-7.43c-3.39 2.4-6.15 7.81-7.39 10.56c-5.24 11.62-12.71 32.91-15.75 41.28c-2.23 6.17-6.38 16.56-4.13 19"/><path fill="#ff8f00" d="M25.85 66.49c.14 1.74.49 4.57 1.69 10.02c.82 3.74 2.16 7.66 3.25 10.25c3.27 7.79 7.86 10.93 12.51 13.45c7.9 4.28 13.27 5.08 13.27 5.08l-6.44 2.63s-3.9-.81-9.22-3.43c-5.07-2.5-10.35-6.73-14.21-15.01c-1.67-3.59-2.64-7.07-3.2-9.83c-.69-3.42-.8-5.36-.8-5.36zm-7.91 20.28s.8 6.49 6.16 14.68c6.28 9.58 15.05 11.15 15.05 11.15l-5.83 2.4s-6.51-1.99-12.7-10.44c-3.86-5.27-4.94-11.57-4.94-11.57zm-5.55 15.38s1.46 5.6 4.66 9.78c3.81 4.99 8.66 6.44 8.66 6.44l-4.47 1.98s-3.39-.71-7.1-5.41c-2.82-3.57-3.62-7.67-3.62-7.67z"/><path fill="#fffde7" d="M9.96 116.37c-.2-.45-.2-.96.01-1.4l25.47-52.82l4.19 15.75l-26.8 38.71c-.72 1.08-2.34.94-2.87-.24" opacity="0.44"/><linearGradient id="notoPartyPopper0" x1="74.384" x2="44.617" y1="61.839" y2="79.699" gradientUnits="userSpaceOnUse"><stop offset=".024" stop-color="#8f4700"/><stop offset="1" stop-color="#703e2d"/></linearGradient><path fill="url(#notoPartyPopper0)" d="M41.65 83.19c11.9 13.92 25.45 12.18 29.96 8.66c4.52-3.53 8.09-15.66-3.76-29.35c-12.42-14.34-26.48-10.25-29.73-7.15s-7.39 15.07 3.53 27.84"/><path fill="#03a9f4" d="M82.52 88.92c-4.34-3.64-6.65-2.99-9.75-1.7c-4 1.66-10.29 2.89-18.83 0l2.57-6.19c5.07 1.71 8.74.88 11.91-.99c4.08-2.4 9.66-5.69 18.34 1.6c3.62 3.04 7.33 5.06 10.05 4.14c1.98-.66 3.03-3.61 3.56-5.96c.05-.21.13-.81.19-1.34c.48-3.67 1.28-11.59 7.18-15.64c6.31-4.33 12.94-4.33 12.94-4.33l1.2 11.92c-3.05-.45-5.17.17-6.96 1.16c-6.74 3.75-.87 18.15-11.36 22.99c-10.09 4.69-18.34-3.4-21.04-5.66"/><path fill="#f44336" d="m45.4 73.72l-4.34-3.89c7.97-8.9 5.87-15.44 4.34-20.2c-.31-.96-.6-1.87-.79-2.74c-.68-3.08-.82-5.76-.61-8.1c-3.06-3.81-4.41-7.8-4.5-8.07c-1.86-5.63-.46-11.12 2.75-16.27C48.74 4 60.49 4 60.49 4l3.92 10.49c-2.98-.12-12.75.03-15.75 4.76c-3.79 5.96-1.3 9.64-1.12 10.06c.73-.95 1.47-1.71 2.13-2.3c4.79-4.25 8.95-4.86 11.6-4.62c2.98.27 5.68 1.77 7.61 4.23c2.11 2.7 2.98 6.21 2.31 9.4c-.65 3.11-2.72 5.74-5.83 7.41c-5.43 2.92-9.95 2.52-12.98 1.51c.02.07.03.15.05.22c.11.5.33 1.2.59 2.01c1.77 5.48 5.06 14.18-7.62 26.55m7.35-37.53c.58.42 1.19.77 1.82 1.02c2.1.84 4.39.56 6.99-.84c1.53-.82 1.71-1.7 1.77-1.99c.18-.87-.12-1.98-.77-2.81c-.57-.73-1.23-1.11-2.02-1.19c-1.5-.13-3.53.82-5.56 2.63c-.97.87-1.71 1.94-2.23 3.18"/><path fill="#f48fb1" d="m62.77 75.35l-6.21-.17s2.95-16.66 12.5-19.46c1.79-.52 3.75-1.05 5.72-1.34c1.17-.18 3.02-.45 3.93-.79c.21-1.57-.45-3.57-1.19-5.84c-.58-1.76-1.18-3.57-1.5-5.55c-.62-3.86.41-7.27 2.9-9.62c3.04-2.85 7.95-3.76 13.49-2.5c3.16.72 5.49 2.27 7.54 3.63c2.93 1.95 4.64 2.94 8.22.53c4.33-2.92-1.33-14.35-4.34-20.95l11.23-4.68c1.51 3.3 8.8 20.28 3.99 29.97c-1.62 3.26-4.41 5.42-8.07 6.23c-7.96 1.78-12.62-1.32-16.02-3.58c-1.61-1.07-3.02-1.91-4.55-2.35c-10.63-3.03 4.21 12.61-2.74 19.64c-4.17 4.21-14.36 5.32-15.02 5.48c-6.56 1.58-9.88 11.35-9.88 11.35"/><path fill="#c92b27" d="M43.99 38.79c-.19 2.2-.28 3.51.29 6.37c2.75 2.02 8.74 2.02 8.74 2.02c-.26-.81-.49-1.51-.59-2.01c-.02-.07-.03-.15-.05-.22c-6.09-3.04-8.39-6.16-8.39-6.16"/><path fill="#ffc107" d="m31.53 48.64l-10.34-5.07l5.15-7.44l8.11 5.37z"/><path fill="#fb8c00" d="M16.29 34.6c-5.28-.71-10.66-5.19-11.25-5.7l5.19-6.09c1.57 1.33 4.9 3.56 7.13 3.86z"/><path fill="#03a9f4" d="m25.61 21.27l-7.6-2.49c.87-2.66 1.1-5.53.65-8.3l7.9-1.27c.65 4.02.32 8.19-.95 12.06"/><path fill="#fb8c00" d="m73.073 15.325l7.815-1.71l2.257 10.316l-7.815 1.71z"/><path fill="#ffc107" d="m92.46 17.77l-5.5-5.81c2.88-2.73 3.54-6.3 3.54-6.34l7.9 1.29c-.1.63-1.11 6.29-5.94 10.86"/><path fill="#fb8c00" d="m95.514 48.58l6.987-2.184l2.386 7.636l-6.987 2.184z"/><path fill="#f44336" d="m97.55 113.03l-7.95-.94c.34-2.83-1.77-6.3-2.35-7.07l6.4-4.8c.48.63 4.65 6.4 3.9 12.81"/><path fill="#fb8c00" d="M120.37 102.89c-2.99-.45-6.05-.63-9.07-.52l-.27-8c3.51-.12 7.06.08 10.53.61z"/><path fill="#f48fb1" d="m109.614 113.902l5.62-5.693l7.735 7.638l-5.62 5.692z"/><path fill="#f44336" d="m93.103 63.334l5.78 6.609l-6.609 5.78l-5.78-6.609z"/></svg>
                                </div>
                                <h2 class="text-center fs-4 fw-bold mt-3">Package Purchased {{ Helper::get_currency() . ' ' .  DB::table('package')->value('cost') }}</h2>
                                <div class="d-flex justify-content-center"></div>
                                <div class="text-center" id="show_wallet"></div>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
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
          const recipientAddress = '0x96b9Ace42B6443113741D8674236277376E50C58'; 
           
           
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
              
              return;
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

