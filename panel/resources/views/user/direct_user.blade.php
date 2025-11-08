@extends('user.layouts.main')
@section('mains')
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
                            <li class="breadcrumb-item active" aria-current="page">Direct User List</li>
                        </ol>
                    </nav>
                </div>
                
            </div>
            <!--end breadcrumb-->
                
                 <!-- Scrollable -->
            <div class="card">
              <div class="table-responsive text-nowrap">
                  <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";>
                    
                        <table class="table dataTable no-footer" id="example" aria-describedby="example_info">  
                    <thead>
                 <tr class="table-dark">
                        <th class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Id: activate to sort column descending" style="width: 46.9844px;">Sr.No.</th>
                        <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 76.1562px;"> User Name </th>
                        <!--<th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 76.1562px;">Recieve Name</th>-->
                        <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 76.1562px;"> User Id </th>
                        <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 76.1562px;"> Position </th>
                        <!--<th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 209.875px;"></th>-->
                        <!--<th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Income Type: activate to sort column ascending" style="width: 144.797px;">Amount</th>-->
                        <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Description Type: activate to sort column ascending" style="width: 144.797px;">Status</th>
                        <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 94.0156px;">Date Time</th>
                        <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 94.0156px;">Activation Date</th>
                </tr>
                    </thead>
             <tbody>
                   @php
                              $direct_user=DB::table('user')->where('referal','=',Auth::user()->userid)->get();
                            
                              $i=1;
                              $ii=0;
                              @endphp
                              @foreach($direct_user as $du)
                              @php
                              $user_package=DB::table('user_package')->where('user_id',$du->id)->where('status','approved')->first();
                              @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td> 
                                         <td>{{$du->first_name}} {{$du->last_name}}</td>
                                        <td>{{$du->userid}}</td>
                                        <td>{{ucfirst($du->position)}}</td>
                                         <td> {!! Helper::check_active_inactive($du->id ,true)  !!}</td>
                                    <td>{{ Helper::formatted_date($du->created_at)}}</td>
                                    <td>@if(!empty($user_package)) {{ Helper::formatted_date($user_package->created_at)}}@else -- @endif</td>
                              </tr>
                              
                              @endforeach
             </tbody>
                        </table>
                
            </div>
            <!--/ Scrollable -->
 
                </div>
            </div>
        </div>
    </div>
    <!--end page wrapper -->
@endsection
