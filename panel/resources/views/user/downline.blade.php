@extends('user.layouts.main')
@section('mains')
    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Dashboard</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">My Downline</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card">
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
                                              <td>{{$count_left}}</td>
                                              <th>Total Right Member</th>
                                              <td>{{$count_right}}</td>
                                          </tr>
                                          <tr>
                                              <th>Total Left Business</th>
                                              <td>{{$total_left_business}}</td>
                                              <th>Total Right Business</th>
                                              <td>{{$total_right_business}}</td>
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
            
            <div class="table-responsive text-nowrap">
            <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";>
            <table class="table dataTable no-footer" id="example" aria-describedby="example_info">  
                <thead>
                    <tr class="table-dark">
                        <th>Sr.No.</th>
                        <th>User Id</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Join Date</th>
                        <th>Activated Date</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach($left_right_user['left'] as $value)
                        @php
                            $user = DB::table("user")->where("id", $value)->first();
                        @endphp
                        @php
                            $package = DB::table('user_package')->where('status', 'approved')->where('user_id', $value)->first();
                            $hasActivePackage = $package ? true : false;
                            $activatedDate = $hasActivePackage ? $package->created_at : null;
                        @endphp
                        @if($user)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$user->userid}}</td>
                                <td>{{$user->first_name}} {{$user->last_name}}</td>
                                <td>Left</td>
                                <td>{!! Helper::check_active_inactive($user->id, true) !!}</td>
                                <td>{{ Helper::formatted_date($user->created_at) }}</td>
                                <td>@if($activatedDate==null) NA @else {{ Helper::formatted_date($activatedDate) }} @endif</td>
                            </tr>
                        @endif
                    @endforeach
                    @foreach($left_right_user['right'] as $value)
                        @php
                            $user = DB::table("user")->where("id", $value)->first();
                        @endphp
                        @php
                            $package = DB::table('user_package')->where('status', 'approved')->where('user_id', $value)->first();
                            $hasActivePackage = $package ? true : false;
                            $activatedDate = $hasActivePackage ? $package->created_at : null;
                        @endphp
                        @if($user)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$user->userid}}</td>
                                <td>{{$user->first_name}} {{$user->last_name}}</td>
                                <td>Right</td>
                                <td>{!! Helper::check_active_inactive($user->id, true) !!}</td>
                                <td>{{ Helper::formatted_date($user->created_at) }}</td>
                                 <td>@if($activatedDate==null) NA @else {{ Helper::formatted_date($activatedDate) }} @endif</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
                
            </div>
            <!--/ Scrollable -->

          </div>
          <!-- / Content --> 
        </div>
            <!--  -->
        </div>
         
@endsection
