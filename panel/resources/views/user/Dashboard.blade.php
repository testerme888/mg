@extends('user.layouts.main')
@section('mains')
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!--start page wrapper -->
<style>
    .password-span {
    display: block;  
    word-wrap: break-word; 
    font-size: 16px;  
    padding: 10px;
    background-color: #f9f9f9;
     border: 2px dotted #00acee;
         
    color: black;
    border-radius: 5px;
    margin: 10px 0;
    overflow: hidden;
}
.text-white {
    color: #f8f4f6 !important;
}
.card {
    background: #0f0d0d !important;
}
@media (max-width: 600px) {
    .password-span {
        font-size: 14px;  
        padding: 8px;
    }
}

@media (max-width: 400px) {
    .password-span {
        font-size: 12px;  
        padding: 6px;
    }
}

</style>
<style>
    
  

.bg-purple{
    background: #7469e3;
}

.border-purple{
    border-color: #7469e3;
}
.card-text-green{
    color: #7469e3;
}

.bg-green{
    background-color: #5dcf5dad;
}
.card-text-green{
    color: black;
}

.card_bg_1{
    background: #5dcf5dad;
}
.card_bg_2{
    background: #b5afff;
}
.card_bg_3{
    background: #ffa50099;
}
.card_bg_4{
    background: #72eaff7a;
}
.card_bg_5{
    background: #ff70298a;
}
.card_bg_6{
    background: #9cd1ffb5;
}

 #imageModal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;  /* Center vertically and horizontally */
        }

        #imageModal .modal-content {
            position: relative;
            padding: 0;
            background-color: transparent;
            border: none;
            width: 80%;
            max-width: 500px; /* Maximum width to prevent it from getting too large */
        }

        #imageModal img {
            max-width: 50%;
            height: auto;
            display: block;
            border-radius: 8px; /* Add slight rounding to the image */
        }

        .close {
            position: absolute;
            top: 10px;
            right: 10px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 5px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1001;
        }

        .close:hover, .close:focus {
            color: red;
            text-decoration: none;
        }

        /* Media Queries for Responsiveness */
        @media (max-width: 768px) {
            #imageModal .modal-content {
                width: 90%; /* Increase width slightly on small screens */
            }

            .close {
                font-size: 20px;
                top: 5px;
                right: 5px;
            }
        }
</style>
<style>
       .bgc-1{
        background: #827fff;
    }
    .bgc-2{
        background: #fa5d5d;
    }
    .bgc-3{
        background: #ff7c0f;
    }
    .bgc-4{
        background: #60a0ff;
    }
    .bgc-5{
        background: #313b49;
    }
    .bgc-6{
        background: #00a51c94;
    }
    
    .income-cards i.bx{
        font-size: 54px;
        color: white;
    }
    .income-cards .title{
        font-size: 22px;
        font-weight: 500;
         color : white !important;
    }
    .income-cards .value{
        font-size: 20px;
    }
    .income-cards {
        color : white !important;
    }
    .income-cards .value{
        width: 100%;
        text-align: right;
         color : white !important;
    }
     .image-container{
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .image-container img.active{
        border: 4px solid  #6abf60;
    }
    .image-container img{
        height: 100px;
        width: 100px;
        border: 4px solid  #ff9f9f;
        border-radius: 50%;
    }
    
    .image-container .data .name{
        font-size: 16px;
        font-weight: 500;
        width: 100%;
        text-align: right;
        margin-bottom: 5px;
    }
    
    .id-green{
        background: #79a2ff;
    }
    .image-container .data{
        color: #8592a3;
        display: flex;
        align-items: end;
        flex-direction: column;
        justify-content: right;
    }    
    
    .image-container .data .id{
        font-size: 15px;
        font-weight: 400;
        padding: 2px 15px;
        background: #46912a;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 30px;
        color: white;
        width:  fit-content;
        
    }
    .image-container .mini {
        font-size: 15px;
        font-weight: 400;
        padding: 2px 15px;
        background: linear-gradient(45deg, #ff0000, #ff7f00);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 30px;
        color: white;
        border: none;
        width: fit-content;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .image-container .mini:disabled, 
    .image-container .disabled-btn {
        background: green !important;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .image-container .data .id.active{
            background-image: linear-gradient(45deg, #0baf00, #a6ffa1cc);
    }
    .image-container .data .id.inactive{
        background-image: linear-gradient(45deg, #ff0000, #ffbabacc);

    }
    .red-badge{
        background-image: linear-gradient(45deg, #ff0000, #ffbabacc);
        padding: 7px !important;
        font-size: 13px;
    }
    .green-badge{
        background-image: linear-gradient(45deg, #0baf00, #a6ffa1cc);
        padding: 7px !important;
        font-size: 13px;
    }
    
    .card .bottom-data{
        width: 100%;
        height: fit-content;
        display: flex;
    }
    .card .bottom-data .right,
    .card .bottom-data .left{
        width: 50%;
        height: 100%;
        padding: 8px 10px;
    }
    .card .bottom-data .left{
        background: #ff8d00c4;
    }
    .card .bottom-data .right{
        background: #79a2ff;
    }
    .card .bottom-data .head{
        font-size: 19px;
        font-weight: 500;
        color: white;
    }
   
    
    .card .bottom-data .text{
        font-size: 18px;
        font-weight: 600;
         color: white;
    }
    .current-position .text{
        font-size: 15px;
        font-weight: 500;
        color:#6d6d6d ;
            display: flex;
    align-items: center;
    }
    
    .current-position .badge{
        font-size: 17px;
        font-weight: 500;
        
    }
    
    .current-position a{
        cursor: default;
    }
    .referal-fiter{
        height: 50px;
    }
    .referal-fiter .link-area, .referal-fiter a{
        height: 100%;
        min-height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        
    }
    .referal-fiter .link-area{
        width: 80%;
    }
    
    @media(max-width: 500px){
        .link-area{
            font-size: 11px;
        }
    }
    .referal-fiter a{
        width: 10%;
        border-radius: 0px!important;
    }
    
    .referal-fiter .whatsapp{
        background: #24bd24;
    }
    .referal-fiter .whatsapp i{
        font-size: 26px !important;
            padding-left: 2px;
    }
    @media(max-width: 600px){
        .referal-fiter .whatsapp i{
            font-size: 22px !important;
            padding-left: 1px;
        }
    }
    
    .active-check-container i{
            position: absolute;
            left: -40px;
            font-size: 44px;
            top: -12px;
    }
    .active-check-container{
        position: relative;
    }
    
    .progress {
      height: 30px;
    }
    
    .progress-bar {
      line-height: 30px; /* Centers text vertically */
      color: white;
      font-weight: bold;
    }
    rest-progress-bar{
        min-height: 87%;
    }

.card-header {
    background: #5e3d08  !important;
}
/*.card {*/
    
/*    background: #01142b !important;*/
/*}*/
.mobile-only {
    height: 100px !important;
    width: 100px !important;
     border: 0px solid #ff9f9f !important; 
     border-radius: 0% !important; 
}
.whitetd
{
    color: #fff !important;
}

    
</style>
<style>
    @media (max-width: 1024px) { /* Adjust breakpoint as needed */
        .pc-only {
            display: none;
        }
    }
    
     @media (min-width: 1025px) { /* Hide on PC (larger screens) */
        .mobile-only {
            display: none;
        }
    }
    
</style>
<style>
    h2 {
      color: #fff;
      margin-bottom: 20px;
    }

  </style>


<div class="page-wrapper">
    @php 
        $current_recived_direct=DB::table("income_history")->where("received_user",Auth::user()->id)->where("credit_debit","credit")->where("type","direct")->sum('amount');
        $current_recived_level=DB::table("income_history")->where("received_user",Auth::user()->id)->where("credit_debit","credit")->where("type","level")->sum('amount');
        $current_recived_roi=DB::table("income_history")->where("received_user",Auth::user()->id)->where("credit_debit","credit")->where("type","roi")->sum('amount');
        $current_recived_amount=$current_recived_roi;
        $total_invest_amount2=DB::table("user_package")->where("user_id",Auth::user()->id)->where("status","approved")->where("active_status",1)->sum('amount');
        $total_all_limit=$total_invest_amount2;
        
          			             
    @endphp
    @if($current_recived_amount>0 && $total_invest_amount2 > 0)
        @php
            $current_percent=($current_recived_amount*100)/$total_all_limit;
        @endphp
    @else
        @php
            $current_percent=0;
        @endphp
    @endif
    @php
        $banner=DB::table('settings')->where('name','welcome_image')->where('status',"active")->value('value');
    
    @endphp
    @if($banner && session()->has('login_user_id'))
        <div id="imageModal">
            <div class="modal-content"> 
                <span class="close closebtn">&times;</span>
                <img src="{{ Storage::url('app/profileupload/'.$banner)}}" alt="Poster Image" style="max-width:100%; height:auto;">
            </div>
        </div>
    @endif
    <div class="page-content"style="background: #101010 !important;">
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
        <div class="card">
		    <div class="card-header bg-gradient-moonlit">
			    <h6 class="mb-0 text-light">Profile Details & Wallet Summary</h6>
		   </div></br>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-12 g-3 px-3">
                @php
                    $data = Auth::user();
                @endphp
              	{{--<div class="col">
              	    <div class='alert alert-success text-success msg-success'></div>
              	    <div class='alert alert-error text-danger msg-error'></div>
    				<div class="card h-90  radius-10 border-0 bg-gradient-moonlit text-white">
    					<div class="card-body h-100">
    					    <div class="image-container">
    					        <div class="image-box mb-2">
    					            <img class="{{  $active ? 'active' : '' }} pc-only" src="{{ !empty(Auth::user()->image) ? Storage::url('app/profileupload/').Auth::user()->image : asset('/assets/images/avatars/default_user.png')}}" height="300px;"> 
    					           <div class="mobile-only">
    					                <img src="{{ !empty(Auth::user()->image) ? Storage::url('app/profileupload/').Auth::user()->image : asset('/assets/images/avatars/default_user.png')}}" class="logo-icon1 mobile-only" alt="logo icon" height="300px;"> 
                                    </div>
    					        </div>
    				            <div class="data">
    				                <div class="name text-white ">{{ $data->first_name }} {{$data->last_name}}</div>
    				                <div class="id mb-s {{ $active ? 'active' : 'inactive' }}">{{ $data->userid }} </div>
    				                <div class="mt-2 small mb-1 text-white"><b>Since :</b>  {{Helper::formatted_date($data->created_at)}}</div>
    				                <p class="text-white  small">
                                        @php
                                            $user_package=DB::table("user_package")->where("user_id",Auth::user()->id)->where('active_status',1)->first();
                                        @endphp
                                        <b> Active on: </b> @if(!empty($user_package)){{Helper::formatted_date($user_package->created_at)}}@else <span style='color:#ff8a8a;'>dd-mm-YYYY</span> @endif
                                    </p>
    				            </div>
    					    </div>
    					</div>
    				</div>
    			</div>--}}
    			
    			<div class="col">
                    <div class='alert alert-success text-success msg-success'></div>
                    <div class='alert alert-error text-danger msg-error'></div>
                
                    <div class="card h-90 radius-10 border-0 bg-gradient-moonlit text-white">
                        <div class="card-body h-100">
                            <div class="image-container">
                                <div class="image-box mb-2">
                                    <img class="{{ $active ? 'active' : '' }} pc-only" 
                                        src="{{ !empty(Auth::user()->image) ? Storage::url('app/profileupload/').Auth::user()->image : asset('/assets/images/avatars/default_user.png')}}" 
                                        height="300px"> 
                                    <div class="mobile-only">
                                        <img src="{{ !empty(Auth::user()->image) ? Storage::url('app/profileupload/').Auth::user()->image : asset('/assets/images/avatars/default_user.png')}}" 
                                            class="logo-icon1 mobile-only" 
                                            alt="logo icon" 
                                            height="300px"> 
                                    </div>
                                </div>
                
                                <div class="data">
                                    <div class="name text-white pb-2">{{ $data->first_name }} {{$data->last_name}}</div>
                                    <div class="id mb-s {{ $active ? 'active' : 'inactive' }}">{{ $data->userid }}</div>
                                    <div class="mt-2 small mb-1 text-white"><b>Since:</b> {{ Helper::formatted_date($data->created_at) }}</div>
                                    <p class="text-white small">
                                        @php
                                            $user_package = DB::table("user_package")
                                                ->where("user_id", Auth::user()->id)
                                                ->where('active_status', 1)
                                                ->first();
                                        @endphp
                                        <b>Active on:</b> 
                                        @if(!empty($user_package))
                                            {{ Helper::formatted_date($user_package->created_at) }}
                                        @else 
                                            <span style='color:#ff8a8a;'>dd-mm-YYYY</span> 
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    			<div class="col">
    	            <div class="card h-90 radius-10 bg-gradient-moonlit text-white">
                        <div class="card-body">
                            <div class="card-info">
                                <!--<canvas id="myChart" style="width:100%;max-width:300px"></canvas>-->
                                <div class="bottom-data">
                                    <div class="col-12 p-1">
                                        <div class="col-12 text-center">
                                            <div class="d-flex flex-column gap-2">
                                
                                                {{-- LEFT REFERRAL LINK --}}
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <span class="link-area">
                                                        <span class='text-warning'>Left Referral -</span>
                                                        <span id="left-ref-link">{{ $_SERVER['SERVER_NAME'] }}/register?referal={{ $data->userid }}&position=left</span>
                                                    </span>
                                
                                                    {{-- Copy Button --}}
                                                    <a href="javascript:void(0)" onclick="copyReferral('left-ref-link')" 
                                                        class="btn btn-sm px-1 d-flex align-items-center justify-content-center text-white border-start border-end"
                                                        style="height: 100%">
                                                        <i class='bx bx-copy ms-1' style="font-size: 20px;"></i>
                                                    </a>
                                
                                                    {{-- WhatsApp Share --}}
                                                    <a class="whatsapp px-1"
                                                       href="https://wa.me/?text=https://{{ $_SERVER['SERVER_NAME'] }}/register?referal={{ $data->userid }}&position=left"
                                                       target='_blank'>
                                                        <i class="lni lni-whatsapp m-0" style='font-size: 22px; color: green;'></i>
                                                    </a>
                                                </div>
                                
                                                {{-- 🌿 RIGHT REFERRAL LINK --}}
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <span class="link-area">
                                                        <span class='text-warning'>Right Referral -</span>
                                                        <span id="right-ref-link">{{ $_SERVER['SERVER_NAME'] }}/register?referal={{ $data->userid }}&position=right</span>
                                                    </span>
                                
                                                    {{-- Copy Button --}}
                                                    <a href="javascript:void(0)" onclick="copyReferral('right-ref-link')" 
                                                        class="btn btn-sm px-1 d-flex align-items-center justify-content-center text-white border-start border-end"
                                                        style="height: 100%">
                                                        <i class='bx bx-copy ms-1' style="font-size: 20px;"></i>
                                                    </a>
                                
                                                    {{-- WhatsApp Share --}}
                                                    <a class="whatsapp px-1"
                                                       href="https://wa.me/?text=https://{{ $_SERVER['SERVER_NAME'] }}/register?referal={{ $data->userid }}&position=right"
                                                       target='_blank'>
                                                        <i class="lni lni-whatsapp m-0" style='font-size: 22px; color: green;'></i>
                                                    </a>
                                                </div>
                                
                                            </div>
                                        </div>
                                
                                        {{-- Keep your income section below --}}
                                        <div class="wallet-overview m-0 p-0">
                                            <div class="row g-0">
                                                <div class="col-12">
                                                    <div class="border-success shadow-sm m-0">
                                                        <a href="{{ route('team-matching-list') }}" class="text-decoration-none">
                                                            <div class="d-flex align-items-center justify-content-between p-1">
                                                                <div class="d-flex align-items-center">
                                                                    <span class="fs-6 text-light fw-bold">Income</span>
                                                                </div>
                                                                <span class="text-success fw-bold small">
                                                                    @php
                                                                        $team_matching = DB::table('income_history')
                                                                            ->where('received_user', Auth::user()->id)
                                                                            ->where('type', '=', 'team_matching')
                                                                            ->where('credit_debit', 'credit')
                                                                            ->sum('amount');
                                                                    @endphp
                                                                    {{ Helper::get_currency() }} {{ number_format($team_matching, 2, '.', '') }}
                                                                </span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    	        </div>
            </div>
        </div>
        <div class="card">
    		<div class="card-header bg-gradient-ibiza">
    			 <h6 class="mb-0 text-light">Team Summary</h6>
    		 </div></br>
    		<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 px-3">
                <div class="col">
    				<div class="card radius-10 bg-gradient-deepblue">
        				<a href="{{ route('direct-user') }}">   
        				    <div class="card-body">
        				        <div class="d-flex align-items-center">
        					        <div>
        					            <h6 class="mb-1 text-white">Total Direct</h6>
        						        <h5 class="mb-0 text-white">{{$total_dairect}}</h5>
        					        </div>
        						    <div class="ms-auto">
                                        <i class='bx bx-user fs-3 text-white'></i>
        						    </div>
        					    </div>
        				    </div>
        				</a>
        			</div>
    			</div> 
                <div class="col">
    				<div class="card radius-10 bg-gradient-moonlit">
    				    {{-- <a href="{{route('total_team')}}">--}}
    				        <div class="card-body">
    					        <div class="d-flex align-items-center">
    					            <div>
        					            <h6 class="mb-1 text-white">Total Team</h6>
        						        {{-- <h5 class="mb-0 text-white">{{$total_team}}</h5>--}}
        						        <h5 class="mb-0 text-white">{{$total_count_left_right_user}}</h5>
        					        </div>
    						
    						        <div class="ms-auto">
                                        <i class='bx bx-group fs-3 text-white'></i>
    						        </div>
    					        </div>
    				        </div>
    				    {{--</a>--}}
    			    </div>
    			</div>
                <div class="col">
    				<div class="card radius-10 bg-gradient-ohhappiness">
    				    <div class="card-body">
    					    <div class="d-flex align-items-center">
    					        <div>
        					        <h6 class="mb-1 text-white">Active Team</h6>
        						    <h5 class="mb-0 text-white">{{$total_active_user}}</h5>
        				        </div>
    						    <div class="ms-auto">
                                    <i class='bx bx-user-check fs-3 text-success'></i>
    						    </div>
    					    </div>
    				    </div>
    			    </div>
    			</div>
                <div class="col">
    				<div class="card radius-10 bg-gradient-ibiza">
    				    <div class="card-body">
    					    <div class="d-flex align-items-center">
    						    <div>
        					        <h6 class="mb-1 text-white">Inactive Team</h6>
        						    <h5 class="mb-0 text-white">{{$total_inactive_user}}</h5>
        					    </div>
        						<div class="ms-auto">
                                    <i class='bx bx-user-minus fs-3 text-danger'></i>
        						</div>
    					    </div>
    				    </div>
    			    </div>
    			</div>
            </div>
        </div>
        {{--<div class="card">
    		<div class="card-header bg-gradient-ohhappiness">
    		  <h6 class="mb-0 text-light">Income Summary</h6>
    		</div></br>
    	    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 px-3">
    	    	<div class="col">
    				<div class="card radius-10 bg-gradient-ohhappiness">
    				    <a href="{{route('team-matching-list')}}">
    				    <div class="card-body">
        					<div class="d-flex align-items-center">
        						<div>
            					   <h6 class="mb-1 text-white"> Income</h6>
            					    @php
            					        $team_matching=DB::table('income_history')->where('received_user',Auth::user()->id)->where('type','=','team_matching')->where('credit_debit','credit')->sum('amount');
            					    @endphp
            					   <h4 class="my-1 text-white">{{Helper::get_currency()}} {{number_format($team_matching,2, '.', '')}}</h4>
            					</div>
        						<div class="ms-auto">
                                    <i class='bx bxs-wallet fs-3 text-white'></i>
        						</div>
        					</div>
        					<div class="d-flex align-items-center text-white">
        						<p class="mb-0 font-13 text-success"><i class='bx bxs-right-arrow'></i> Total {{ $received_teamCount }} from 100</p>
        					
        					</div>
    				    </div>
    				    </a>
    			    </div>
    		    </div>
            </div>
        </div>--}}
        <div class="card">
            <div class="card-header bg-gradient-deepblue">
        	    <h6 class="mb-0 text-light">Business</h6>
        	</div></br>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 px-3">
                <div class="col">
    				<div class="card radius-10 bg-gradient-moonlit">
    				    <a href="{{route('activation_fund_history')}}">
    				    <div class="card-body">
    					    <div class="d-flex align-items-center">
    						    <div>
        					        <h6 class="mb-1 text-white">Self Business</h6>
        					            @php
                                            $total_invest_amount=DB::table("user_package")->where("user_id",Auth::user()->id)->where("status","approved")->sum('amount'); 
                                            $startOfMonth = (new DateTime())->modify('first day of this month')->setTime(0, 0, 0);
                                            $total_invest_amount_monthly = DB::table("user_package")->where("user_id", Auth::user()->id)->where("status", "approved")->where("activated_date", ">=", $startOfMonth)->sum('amount');
                                        @endphp
        					        <h4 class="my-1 text-white">{{Helper::get_currency()}} {{ $total_invest_amount}} </h4>
        					    </div>
        						<div class="ms-auto">
                                    <i class='bx bxs-briefcase fs-3 text-white'></i>
        						</div>
    					    </div>
        					<div class="d-flex align-items-center text-success">
        					    <p class="mb-0 font-13 text-success">{{Helper::get_currency()}}{{$total_invest_amount_monthly}} from this month </p>
        					</div>
    				    </div>
    				    </a>
    			    </div>
    			</div>
    		    <div class="col">
    			    <div class="card radius-10 bg-gradient-moonlit">
    				    <div class="card-body">
    					    <div class="d-flex align-items-center">
    						    <div>
        					        <h6 class="mb-1 text-white">Team Business</h6>
        					        <h4 class="my-1 text-white">{{Helper::get_currency()}} {{$total_team_investment}}</h4>
        					    </div>
    						    <div class="ms-auto">
                                    <i class='bx bxs-briefcase fs-3 text-white'></i>
    						    </div>
    					    </div>
    					    <div class="d-flex align-items-center text-success">
    					        <p class="mb-0 font-13 text-success" style="color: #ff6035 ;">{{Helper::get_currency()}}{{$total_team_investment_monthly}} from this month </p>
    					    </div>
    				    </div>
    			    </div>
    			</div>
    			<div class="col">
    			    <div class="card radius-10 bg-gradient-ohhappiness">
    				    <div class="card-body">
    					    <div class="d-flex align-items-center">
    						    <div>
        					        <h6 class="mb-1 text-white">Left Business</h6>
        					        <h4 class="my-1 text-white">{{Helper::get_currency()}} {{ $leftBusiness }}</h4>
        					    </div>
        						<div class="ms-auto">
                                    <i class='bx bxs-briefcase fs-3 text-white'></i>
        						</div>
    					    </div>
    					    <div class="d-flex align-items-center text-white"></div>
        					<div class="d-flex align-items-center text-success">
        					    <p class="mb-0 font-13 text-success">{{Helper::get_currency()}}{{$leftBusinessThisMonth}} from this month </p>
        					</div>
    				    </div>
    			    </div>
    			</div>
                <div class="col">
    				<div class="card radius-10 bg-gradient-ibiza ">
    			        <div class="card-body">
    					    <div class="d-flex align-items-center">
    						    <div>
        					        <h6 class="mb-1 text-white">Right Business</h6>
        					        <h4 class="my-1 text-white">{{Helper::get_currency()}} {{ $rightBusiness }}</h4>
        					    </div>
        						<div class="ms-auto">
                                    <i class='bx bxs-briefcase fs-3 text-white'></i>
        						</div>
    					    </div>
    					    <div class="d-flex align-items-center text-white"></div>
    						<div class="d-flex align-items-center text-white">
    					        <p class="mb-0 font-13 text-success">{{Helper::get_currency()}}{{$rightBusinessThisMonth}} from this month </p>
    					    </div>
    				    </div>
    			    </div>
    			</div>
    		</div>
    	</div>
    	
    	<div class="card">
            <div class="card-header bg-gradient-deepblue mb-0 pb-0">
        	    <h6 class="text-light">Growth Chart</h6>
        	</div></br>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-2 px-3">
                <div class="chart-container">
                    <canvas id="incomeChart"></canvas>
                  </div>
                  
                  <div class="chart-container">
                    <canvas id="teamCharts"></canvas>
                  </div>
    		</div>
    	</div>
    	

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

 <script>
    const ctx = document.getElementById('incomeChart').getContext('2d');
    const allMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Get current month index (0–11)
        const currentMonth = new Date().getMonth();
        
        // Helper function to get month name with wrapping
        const getMonthName = (offset) => {
          const index = (currentMonth + offset + 12) % 12;
          return allMonths[index];
        };

    const incomeChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: [getMonthName(-5), getMonthName(-4), getMonthName(-3), getMonthName(-2), getMonthName(-1), getMonthName(0), getMonthName(1)],
        datasets: [
          {
            label: 'Self Business',
            data: [70, 160, 330, 20, 320, @json($total_invest_amount_monthly), 0],
            borderColor: '#00bcd4',
            backgroundColor: 'rgba(0, 188, 212, 0.2)',
            fill: true,
            tension: 0.3
          },
          {
            label: 'Team Business',
            data: [110, 130, 350, 270, 390, @json($total_team_investment_monthly), 0],
            borderColor: '#ff9800',
            backgroundColor: 'rgba(255, 152, 0, 0.2)',
            fill: true,
            tension: 0.3
          },
          {
            label: 'Left Business',
            data: [100, 150, 350, 220, 330, @json($leftBusinessThisMonth), 0],
            borderColor: '#8bc34a',
            backgroundColor: 'rgba(139, 195, 74, 0.2)',
            fill: true,
            tension: 0.3
          },
          {
            label: 'Right Business',
            data: [80, 120, 320, 240, 300, @json($rightBusinessThisMonth), 0],
            borderColor: '#e91e63',
            backgroundColor: 'rgba(233, 30, 99, 0.2)',
            fill: true,
            tension: 0.3
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            labels: {
              color: '#fff',
              font: { size: 14 }
            }
          },
          title: {
            display: true,
            text: 'Monthly Business Income Comparison',
            color: '#fff',
            font: { size: 18 }
          }
        },
        scales: {
          x: {
            ticks: { color: '#aaa' },
            grid: { color: 'rgba(255,255,255,0.1)' }
          },
          y: {
            ticks: { color: '#aaa' },
            grid: { color: 'rgba(255,255,255,0.1)' }
          }
        }
      }
    });
    
    $(function(){
    const ctx = document.getElementById('teamCharts').getContext('2d');
    const allMonth = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Get current month index (0–11)
        const currentMonth = new Date().getMonth();
        
        // Helper function to get month name with wrapping
        const getMonthName = (offset) => {
          const index = (currentMonth + offset + 12) % 12;
          return allMonth[index];
        };

    const teamCharts = new Chart(ctx, {
      type: 'line',
      data: {
        labels: [getMonthName(-5), getMonthName(-4), getMonthName(-3), getMonthName(-2), getMonthName(-1), getMonthName(0), getMonthName(1)],
        datasets: [
          {
            label: 'Total Direct',
            data: [0, 0, 0, 0, 0, @json($total_dairect), 0],
            borderColor: '#00bcd4',
            backgroundColor: 'rgba(0, 188, 212, 0.2)',
            fill: true,
            tension: 0.3
          },
          {
            label: 'Total Team',
            data: [10, 13, 35, 27, 39, @json($total_count_left_right_user), 0],
            borderColor: '#ff9800',
            backgroundColor: 'rgba(255, 152, 0, 0.2)',
            fill: true,
            tension: 0.3
          },
          {
            label: 'Active Team',
            data: [0, 15, 50, 20, 30, @json($total_active_user), 0],
            borderColor: '#8bc34a',
            backgroundColor: 'rgba(139, 195, 74, 0.2)',
            fill: true,
            tension: 0.3
          },
          {
            label: 'Inactive Team',
            data: [8, 12, 32, 24, 60, @json($total_inactive_user), 0],
            borderColor: '#e91e63',
            backgroundColor: 'rgba(233, 30, 99, 0.2)',
            fill: true,
            tension: 0.3
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            labels: {
              color: '#fff',
              font: { size: 14 }
            }
          },
          title: {
            display: true,
            text: 'Monthly Team Comparison',
            color: '#fff',
            font: { size: 18 }
          }
        },
        scales: {
          x: {
            ticks: { color: '#aaa' },
            grid: { color: 'rgba(255,255,255,0.1)' }
          },
          y: {
            ticks: { color: '#aaa' },
            grid: { color: 'rgba(255,255,255,0.1)' }
          }
        }
      }
    });
});
  </script>


<script>
function copyReferral(id) {
    const el = document.getElementById(id);
    const range = document.createRange();
    range.selectNode(el);
    window.getSelection().removeAllRanges();
    window.getSelection().addRange(range);
    document.execCommand("copy");
    window.getSelection().removeAllRanges();

    // Optional: Toast-style feedback
    const msg = document.createElement('div');
    msg.innerText = "Copied!";
    msg.style.position = 'fixed';
    msg.style.bottom = '20px';
    msg.style.right = '20px';
    msg.style.background = '#198754';
    msg.style.color = 'white';
    msg.style.padding = '5px 10px';
    msg.style.borderRadius = '5px';
    msg.style.zIndex = '9999';
    document.body.appendChild(msg);
    setTimeout(() => msg.remove(), 1500);
}
</script>

<script>
  $(document).ready(function() {
    // Example dynamic current percentage (replace this with actual dynamic data from server or script)
    var currentPercent = {{$current_percent}};  // Dynamic value passed from server
    var targetPercent = 300;                    // Target is fixed at 300%

    // Calculate the width of the current progress bar based on the current percentage
    var currentProgressWidth = (currentPercent / targetPercent) * 100;

    // Update the current progress bar width, text, and accessibility attributes
    $("#current-progress-bar")
      .css("width", currentProgressWidth + "%")         // Set the width based on current percentage
      .text(currentPercent.toFixed(2) + "%")            // Display the current percentage inside the bar
      .attr("aria-valuenow", currentPercent.toFixed(2)); // Update aria-valuenow for accessibility
   
   var restProgressWidth = ((targetPercent - currentPercent) / targetPercent) * 100;
    $("#rest-progress-bar")
      .css("width", (restProgressWidth) + "%")         // Set the width based on current percentage
      .text((targetPercent - currentPercent).toFixed(2) + "%")            // Display the current percentage inside the bar
      .attr("aria-valuenow", (targetPercent - currentPercent).toFixed(2)); // Update aria-valuenow for accessibility

    // Update the displayed current value text (outside of the progress bar)
    $("#current-percent-text").text(currentPercent.toFixed(2));
    $("#rest-percent-text").text((targetPercent - currentPercent).toFixed(2));
  });
</script>

<script>
var xValues = ["Target Level 300%", "Current Level "+ {{$current_percent}}.toFixed(2)+"%"];
    var yValues = [300-{{$current_percent}}.toFixed(2),{{$current_percent}}.toFixed(2)];
var barColors = [
  "#b91d47",
  "#1e7145",
];

new Chart("myChart", {
  type: "pie",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    title: {
      display: false,
      text: "World Wide Wine Production 2018"
    }
  }
});
</script>
<!--end page wrapper -->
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
        
        document.querySelector("#copy-icon").classList.remove('bx-copy');
        document.querySelector("#copy-icon").classList.add('bx-check-circle');
        setTimeout(function () {
            $('#copy_refreal').removeClass('show');
            $('#copy_refreal').addClass('hidden');
            document.querySelector("#copy-icon").classList.remove('bx-check-circle');
            document.querySelector("#copy-icon").classList.add('bx-copy');

        }, 1000)
    }
</script>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script>
     $(document).ready(function () {
            // Automatically open modal when page loads
            $('#imageModal').fadeIn();

            // Close Modal
            $('.closebtn').click(function () {
                console.log(123);
                $('#imageModal').fadeOut();
            });

            // Close on outside click
            $(window).click(function (e) {
                if ($(e.target).is('#imageModal')) {
                    $('#imageModal').fadeOut();
                }
            });
            
            $('.msg-success').hide();
            $('.msg-error').hide();
            
            $('#apply').on('click', function(e) {
               $('#apply').prop('disabled', true);
                var dataId = $(this).data('id');
                
                
                $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            
                $.ajax({
                    url: "{{ route('gift_request') }}", 
                    type: "POST",
                    data: {
                        id: dataId
                    },
                    success: function(response) {
                        if(response){
                        $('#apply').text("Gift is Pending");
                        $('.msg-success').show();
                        $('.msg-success').text("Your Apply Send Successfully...");
                        }else{
                            $('.msg-error').show();
                        $('.msg-error').text("Address is not found !");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("Failed")
                        
                    }
                });
            });
        });
</script>
@endsection