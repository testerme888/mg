@extends('user.layouts.main')
@section('mains') 
 
<script src="https://code.jquery.com/jquery-1.12.4.min.js"> </script> 
<script src="{{asset('tree-assets/js/jquery-ui-1.10.4.custom.min.js')}}"></script>
 
<style> 
    tr,td,th{
        align:center;
        text-align:center;
        text-transform:uppercase;
        font-size:0.75rem;
    }
  
    b{
       font-size:1rem;
    }
  
    td{
    	overflow: hidden;
    	z-index: 1;
    	position: relative;
    	transition: all 0.3s ease 0s;
    }

    /*td:before, td:after {*/
    /*	content: "";*/
    /*	width: 100%;*/
    /*	height: 100%;*/
     
    /*	background:#E5F0FC;*/
    /*	position: absolute;*/
    /*	top: 0;*/
    /*	left: 0;*/
    /*	opacity: 0;*/
    /*	z-index: -1;*/
    /*	transform: scale(0.1);*/
    /*	transform-origin: left top 0;*/
    /*	transition: all 0.3s ease 0s;*/
    /*}*/

    td:after {
    	top: auto;
    	left: auto;
    	bottom: 0;
    	right: 0;
    	transform-origin: right bottom 0;
    }

    td:hover:before, td:hover:after {
    	opacity: 1;
    	transform: scale(1);
    	transition: all 0.3s linear 0s;
    }
</style>

    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content" id='page-content'>
            <h6 class="mb-0 text-uppercase alert  ">Matrix Tree  </h6>
            <hr /> 
            <!-- Scrollable -->
            <div class="card" > 
                @if(empty($direct_upline_userids)) 
                @else 
                   <span class='py-2 px-3' >@foreach($direct_upline_userids as $duu) <b>{!!$duu!!}</b>  > @endforeach</span>
                @endif  
                <center>
                    <div class="color-sidebar sidebarcolor8 color-header headercolor2">
                        <div class="card p-3 m-4" style="text-align:center;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive text-nowrap">
                                        <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";>
                                            <table class="table  table-bordered"  aria-describedby="example_info"> 
                                                <tr>
                                                    <th colspan="2"><h5>TOTAL DOWNLINE</h5></th>
                                                        <td colspan="2"><h5>{{$total_downline}}</h5></td>
                                                </tr>
                                                <tr>
                                                    <th>Total Left Member</th>
                                                        <td>{{count($left_right_user['left'])}}</td>
                                                    <th>Total Right Member</th>
                                                        <td>{{count($left_right_user['right'])}}</td>
                                                </tr>
                                                <tr>
                                                    <!--<th colspan="2">Business Summary</th>-->
                                                    <th colspan="4">Business Summary</th>
                                                </tr>
                                                <tr>
                                                    <!--<th>Total Left Business</th>-->
                                                    <!--<th>Total Right Business</th>-->
                                                    <th colspan="2">Total Left Business</th>
                                                    <th colspan="2">Total Right Business</th>
                                                </tr>
                                                <tr>
                                                    <!--<td>{{$repurchase_business['left']}}</td>-->
                                                    <!--<td> {{$repurchase_business['right']}}</td>-->
                                                    <td colspan="2">{{$left_right_business['left']}}</td>
                                                    <td colspan="2">{{$left_right_business['right']}}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="orgChartContainer">
                            <div id="orgChart"></div>
                        </div></br>
                    </div>
                    <div style="padding: 14px;">
                        <form action="" >
                            @csrf 
                            <label for="userid">Select User:</label>
                            <select class="form-select" name="user_id" id="select_user_form_search" style="width: 300px"  required>
                                <option disabled selected value="">Select --</option>
                                @foreach($downline as $d)
                                <option value="{{ $d->id }}">{{ $d->userid }} ({{$d->first_name}}{{$d->last_name}})</option>
                                @endforeach
                            </select>
                            <br><br>
                            <input type="submit" value="Search">
                        </form>
                    </div>
                    <div id="tree" class="table-responsive" style="padding: 14px; ";>
                        <table class='table table-bordered'  style='width:100%;'> 
                            <tr>
                                <td colspan="9">
                                    @if($current_main_user->image)
                                        <img src="{{ Storage::url('app/profileupload/') . $current_main_user->image }}" 
                                            width="60px" height="60px" class="img-fluid rounded-circle hover-container" 
                                            style="border-radius: 50% !important; width:60px;height: 60px;" 
                                            onmouseover="openBusinessModal('{{ $current_main_user->first_name }}', '{{ $current_main_user->last_name }}', '{{ Helper::getSelfBusiness($current_main_user->id) }}', '{{ Helper::getTeamBusiness($current_main_user->id) }}','{{ Helper::getleftTeamBusiness($current_main_user->id) }}','{{ Helper::getrightTeamBusiness($current_main_user->id) }}')" 
                                            data-bs-toggle="modal" data-bs-target="#businessModal">
                                    @else  
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                            onmouseover="openBusinessModal('{{ $current_main_user->first_name }}', '{{ $current_main_user->last_name }}', '{{ Helper::getSelfBusiness($current_main_user->id) }}', '{{ Helper::getTeamBusiness($current_main_user->id) }}','{{ Helper::getleftTeamBusiness($current_main_user->id) }}','{{ Helper::getrightTeamBusiness($current_main_user->id) }}')" 
                                            data-bs-toggle="modal" data-bs-target="#businessModal">
                                    @endif
                                    <br>
                                    {{$current_main_user->first_name}} {{$current_main_user->last_name}}
                                    <br> 
                                    @php
                                        $count_main = DB::table("user_package")->where("status", "approved")->where("user_id", $current_main_user->id)->count();
                                    @endphp
                                    <b>
                                        @if($count_main > 0)
                                            <span style="color:green">{{$current_main_user->userid}}</span>
                                            <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                        @else
                                            <span style="color:red">{{$current_main_user->userid}}</span>
                                            <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                        @endif
                                    </b>
                                </td>
                            </tr>

                            
                            <tr> 
                                <th colspan='9'>
                                    &nbsp; &nbsp; &nbsp;<img height="60" width="500" src='{{asset("tree-assets/lines/line.png")}}' >
                                </th>
                            </tr>
                            
                            <tr>
                                <td colspan="6">
                                    @if(!empty($matrix_structure[0])) 
                                        @php
                                            $count_1st = DB::table("user_package")->where("status", "approved")->where("user_id", $matrix_structure[0]->id)->count();
                                        @endphp
                                        @if($matrix_structure[0]->image)
                                            <img src="{{ Storage::url('app/profileupload/') . $matrix_structure[0]->image }}" 
                                                width="60px" height="60px" class="img-fluid rounded-circle" 
                                                style="border-radius: 50% !important;" 
                                                onmouseover="openBusinessModal('{{ $matrix_structure[0]->first_name }}', '{{ $matrix_structure[0]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[0]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[0]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[0]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[0]->id) }}')" 
                                                data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @else 
                                            <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                                onmouseover="openBusinessModal('{{ $matrix_structure[0]->first_name }}', '{{ $matrix_structure[0]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[0]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[0]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[0]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[0]->id) }}')" 
                                                data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @endif
                                        <br>{{ $matrix_structure[0]->first_name }} {{ $matrix_structure[0]->last_name }} <br>
                                        <b>
                                            @if($count_1st > 0)
                                                <span>
                                                    <a href='?user_id={{$matrix_structure[0]->id}}' style="color:green">{{ $matrix_structure[0]->userid }}</a> 
                                                    <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @else
                                                <span>
                                                    <a href='?user_id={{$matrix_structure[0]->id}}' style="color:red">{{ $matrix_structure[0]->userid }}</a> 
                                                    <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @endif 
                                        </b>
                                    @else 
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-empty.png') }}">
                                        <br>
                                        <a href='{{ url("/") }}/user_registers/785{{Auth::user()->id}}23/left'>
                                       
                                            <p style='color:red;'>+ADD</p>
                                        </a>
                                    @endif
                                </td>
                                <td colspan="3">  
                                    @if(!empty($matrix_structure[2])) 
                                        @php
                                            $count_2st = DB::table("user_package")->where("status", "approved")->where("user_id", $matrix_structure[2]->id)->count();
                                        @endphp
                                        
                                        @if($matrix_structure[2]->image)  
                                            <img src="{{ Storage::url('app/profileupload/') . $matrix_structure[2]->image }}" 
                                                width="60px" height="60px" class="img-fluid rounded-circle" 
                                                onmouseover="openBusinessModal('{{ $matrix_structure[2]->first_name }}', '{{ $matrix_structure[2]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[2]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[2]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[2]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[2]->id) }}')" 
                                                data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @else  
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" 
                                                data-bs-html="true" data-bs-sanitize="false" data-bs-title="Business" 
                                                data-bs-content="<b>Self Business :</b> {{ Helper::get_currency() }} {{ Helper::getSelfBusiness($matrix_structure[2]->id) }}  <br/><b>Team Business : </b> {{ Helper::get_currency() }} {{ Helper::getTeamBusiness($matrix_structure[2]->id) }} ">
                                                <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                                    onmouseover="openBusinessModal('{{ $matrix_structure[2]->first_name }}', '{{ $matrix_structure[2]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[2]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[2]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[2]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[2]->id) }}')" 
                                                    data-bs-toggle="modal" data-bs-target="#businessModal">
                                            </span>
                                        @endif
                                        
                                        <br> 
                                        {{ $matrix_structure[2]->first_name }} {{ $matrix_structure[2]->last_name }} <br>  
                                        <b> 
                                            @if($count_2st > 0)
                                                <span>
                                                    <a href="?user_id={{ $matrix_structure[2]->id }}" style="color:green">{{ $matrix_structure[2]->userid }}</a> 
                                                    <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @else
                                                <span>
                                                    <a href="?user_id={{ $matrix_structure[2]->id }}" style="color:red">{{ $matrix_structure[2]->userid }}</a> 
                                                    <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                                </span> 
                                            @endif 
                                        </b> 
                                    @else 
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-empty.png') }}" > 
                                        <br> 
                                        <a href="{{ url("/") }}/user_registers/785{{ Auth::user()->id }}23/right">
                                            <p style="color:red;">+ADD </p>
                                        </a>    
                                    @endif   
                                </td>
                            </tr>
                            <tr>
                                <th colspan='6'>&nbsp; &nbsp;<img height="60" width="250" src='{{asset("tree-assets/lines/line.png")}}'> </th>
                                {{-- <th colspan='3'>&nbsp; &nbsp;<img  height="60" width="250"  src='{{asset("tree-assets/lines/line.png")}}' > </th>--}}
                                <th colspan='3'>&nbsp; &nbsp;<img height="60" width="250" src='{{asset("tree-assets/lines/line.png")}}'></th>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    @if(!empty($matrix_structure[3]))
                                        @php
                                            $count_3st = DB::table("user_package")->where("status", "approved")->where("user_id", $matrix_structure[3]->id)->count();
                                        @endphp
                                        @if($matrix_structure[3]->image)
                                            <img src="{{ Storage::url('app/profileupload/').$matrix_structure[3]->image }}" width="60px" height="60px" class="img-fluid rounded-circle" style="border-radius: 50% !important; width:60px;height: 60px;" 
                                                 onmouseover="openBusinessModal('{{ $matrix_structure[3]->first_name }}', '{{ $matrix_structure[3]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[3]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[3]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[3]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[3]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @else
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-sanitize="false" data-bs-title="Business" 
                                                  data-bs-content="<b>Self Business :</b> {{ Helper::get_currency() }} {{ Helper::getSelfBusiness($matrix_structure[3]->id) }}  <br/><b>Team Business : </b> {{ Helper::get_currency() }} {{ Helper::getTeamBusiness($matrix_structure[3]->id) }} ">
                                                <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                                     onmouseover="openBusinessModal('{{ $matrix_structure[3]->first_name }}', '{{ $matrix_structure[3]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[3]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[3]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[3]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[3]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                            </span>
                                        @endif
                                        <br> 
                                        {{ $matrix_structure[3]->first_name }} {{ $matrix_structure[3]->last_name }} <br> 
                                        <b> 
                                            @if($count_3st > 0)
                                                <span><a href="?user_id={{ $matrix_structure[3]->id }}" style="color:green">{{ $matrix_structure[3]->userid }}</a> 
                                                    <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @else
                                                <span><a href="?user_id={{ $matrix_structure[3]->id }}" style="color:red">{{ $matrix_structure[3]->userid }}</a> 
                                                    <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                                </span> 
                                            @endif 
                                        </b> 
                                    @else
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-empty.png') }}" >
                                        <br>
                                        <a href="{{ url("/") }}/user_registers/785{{ Auth::user()->id }}23/left">
                                            <p style="color:red;">+ADD </p>
                                        </a> 
                                    @endif
                                </td>
                                <td colspan="2">
                                    @if(!empty($matrix_structure[5]))
                                        @php
                                            $count_5st = DB::table("user_package")->where("status", "approved")->where("user_id", $matrix_structure[5]->id)->count();
                                        @endphp
                                        @if($matrix_structure[5]->image)
                                            <img src="{{ Storage::url('app/profileupload/').$matrix_structure[5]->image }}" width="60px" height="60px" class="img-fluid rounded-circle" style="border-radius: 50% !important; width:60px;height: 60px;" 
                                                 onmouseover="openBusinessModal('{{ $matrix_structure[5]->first_name }}', '{{ $matrix_structure[5]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[5]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[5]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[5]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[5]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @else 
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-sanitize="false" data-bs-title="Business" 
                                                  data-bs-content="<b>Self Business :</b> {{ Helper::get_currency() }} {{ Helper::getSelfBusiness($matrix_structure[5]->id) }} <br/><b>Team Business : </b> {{ Helper::get_currency() }} {{ Helper::getTeamBusiness($matrix_structure[5]->id) }} ">
                                                <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                                     onmouseover="openBusinessModal('{{ $matrix_structure[5]->first_name }}', '{{ $matrix_structure[5]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[5]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[5]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[5]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[5]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                            </span>
                                        @endif
                                        <br> 
                                        {{ $matrix_structure[5]->first_name }} {{ $matrix_structure[5]->last_name }} <br> 
                                        <b> 
                                            @if($count_5st > 0)
                                                <span><a href="?user_id={{ $matrix_structure[5]->id }}" style="color:green">{{ $matrix_structure[5]->userid }}</a> 
                                                    <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @else
                                                <span><a href="?user_id={{ $matrix_structure[5]->id }}" style="color:red">{{ $matrix_structure[5]->userid }}</a> 
                                                    <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                                </span> 
                                            @endif 
                                        </b> 
                                    @else
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-empty.png') }}" >
                                        <br>
                                        <a href="{{ url("/") }}/user_registers/785{{ Auth::user()->id }}23/left">
                                            <p style="color:red;">+ADD </p>
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($matrix_structure[9]))
                                        @php
                                            $count_9st = DB::table("user_package")->where("status", "approved")->where("user_id", $matrix_structure[9]->id)->count();
                                        @endphp
                                        @if($matrix_structure[9]->image)
                                            <img src="{{ Storage::url('app/profileupload/').$matrix_structure[9]->image }}" width="60px" height="60px" class="img-fluid rounded-circle" style="border-radius: 50% !important; width:60px;height: 60px;" 
                                                 onmouseover="openBusinessModal('{{ $matrix_structure[9]->first_name }}', '{{ $matrix_structure[9]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[9]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[9]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[9]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[9]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @else  
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-sanitize="false" data-bs-title="Business" 
                                                  data-bs-content="<b>Self Business :</b> {{ Helper::get_currency() }} {{ Helper::getSelfBusiness($matrix_structure[9]->id) }} <br/><b>Team Business : </b> {{ Helper::get_currency() }} {{ Helper::getTeamBusiness($matrix_structure[9]->id) }}">
                                                <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                                     onmouseover="openBusinessModal('{{ $matrix_structure[9]->first_name }}', '{{ $matrix_structure[9]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[9]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[9]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[9]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[9]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                            </span>
                                        @endif
                                        <br> 
                                        {{ $matrix_structure[9]->first_name }} {{ $matrix_structure[9]->last_name }} <br> 
                                        <b> 
                                            @if($count_9st > 0)
                                                <span><a href="?user_id={{ $matrix_structure[9]->id }}" style="color:green">{{ $matrix_structure[9]->userid }}</a> 
                                                    <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @else
                                                <span><a href="?user_id={{ $matrix_structure[9]->id }}" style="color:red">{{ $matrix_structure[9]->userid }}</a> 
                                                    <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                                </span> 
                                            @endif 
                                        </b> 
                                    @else
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-empty.png') }}" >
                                        <br>
                                        <a href="{{ url("/") }}/user_registers/785{{ Auth::user()->id }}23/right">
                                            <p style="color:red;">+ADD </p>
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($matrix_structure[11]))
                                        @php
                                            $count_11st = DB::table("user_package")->where("status", "approved")->where("user_id", $matrix_structure[11]->id)->count();
                                        @endphp
                                        @if($matrix_structure[11]->image)
                                            <img src="{{ Storage::url('app/profileupload/').$matrix_structure[11]->image }}" width="60px" height="60px" class="img-fluid rounded-circle" style="border-radius: 50% !important; width:60px;height: 60px;" 
                                                 onmouseover="openBusinessModal('{{ $matrix_structure[11]->first_name }}', '{{ $matrix_structure[11]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[11]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[11]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[11]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[11]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                        @else  
                                            <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-sanitize="false" data-bs-title="Business" 
                                                  data-bs-content="<b>Self Business :</b> {{ Helper::get_currency() }} {{ Helper::getSelfBusiness($matrix_structure[11]->id) }} <br/><b>Team Business : </b> {{ Helper::get_currency() }} {{ Helper::getTeamBusiness($matrix_structure[11]->id) }} ">
                                                <img height="60" width="60" src="{{ asset('tree-assets/Images/user-icon.png') }}" 
                                                     onmouseover="openBusinessModal('{{ $matrix_structure[11]->first_name }}', '{{ $matrix_structure[11]->last_name }}', '{{ Helper::getSelfBusiness($matrix_structure[11]->id) }}', '{{ Helper::getTeamBusiness($matrix_structure[11]->id) }}','{{ Helper::getleftTeamBusiness($matrix_structure[11]->id) }}','{{ Helper::getrightTeamBusiness($matrix_structure[11]->id) }}')" data-bs-toggle="modal" data-bs-target="#businessModal">
                                            </span>
                                        @endif
                                        <br> 
                                        {{ $matrix_structure[11]->first_name }} {{ $matrix_structure[11]->last_name }} <br> 
                                        <b> 
                                            @if($count_11st > 0)
                                                <span><a href="?user_id={{ $matrix_structure[11]->id }}" style="color:green">{{ $matrix_structure[11]->userid }}</a> 
                                                    <i class="lni lni-checkmark-circle" style="color: green;font-size: 20px;font-weight: bold;"></i>
                                                </span>
                                            @else
                                                <span><a href="?user_id={{ $matrix_structure[11]->id }}" style="color:red">{{ $matrix_structure[11]->userid }}</a> 
                                                    <i class="lni lni-cross-circle" style="color: red;font-size: 20px;font-weight: bold;"></i>
                                                </span> 
                                            @endif 
                                        </b> 
                                    @else
                                        <img height="60" width="60" src="{{ asset('tree-assets/Images/user-empty.png') }}" >
                                        <br>
                                        <a href="{{ url("/") }}/user_registers/785{{ Auth::user()->id }}23/right">
                                            <p style="color:red;">+ADD </p>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            
                          <!-- Modal for displaying Business details -->
                            <div class="modal fade" id="businessModal" tabindex="-1" aria-labelledby="businessModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-gradient-moonlit">
                                            <h5 class="modal-title text-white" id="businessModalLabel">Business Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Using Bootstrap grid system (row and col) for structured layout -->
                                            <div class="row mb-2">
                                                <div class="col-4"><b>Name:</b></div>
                                                <div class="col-8"><span id="modalUserName"></span></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-4"><b>Self Business:</b></div>
                                                <div class="col-8"><span id="modalSelfBusiness"></span></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-4"><b>Team Business:</b></div>
                                                <div class="col-8"><span id="modalTeamBusiness"></span></div>
                                            </div>
                                             <div class="row mb-2">
                                                <div class="col-4"><b>Left Business:</b></div>
                                                <div class="col-8"><span id="modalLeftBusiness"></span></div>
                                            </div>
                                             <div class="row mb-2">
                                                <div class="col-4"><b>Right Business:</b></div>
                                                <div class="col-8"><span id="modalRightBusiness"></span></div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </table>
                    </div>
                </center>
            </div>
            <!--/ Scrollable -->
        </div>
    </div>
    <!--end page wrapper -->
<script>
    document.querySelector("#select_user_form_search").addEventListener('change', function(e){
        let form = e.target.closest('form');
        form.submit();
    });
</script>
<script>
    // Function to open the modal and set dynamic data on hover
    function openBusinessModal(firstName, lastName, selfBusiness, teamBusiness,left_business,right_business) {
        // Set the modal content dynamically
        document.getElementById('modalUserName').textContent = firstName + ' ' + lastName;
        document.getElementById('modalSelfBusiness').textContent = '$ ' + selfBusiness ;
        document.getElementById('modalTeamBusiness').textContent = '$ ' + teamBusiness ;
        document.getElementById('modalLeftBusiness').textContent = '$ ' + left_business ;
        document.getElementById('modalRightBusiness').textContent = '$ ' + right_business ;

        // Show the modal programmatically
        var myModal = new bootstrap.Modal(document.getElementById('businessModal'));
        myModal.show();
    }
</script>
@endsection
                      