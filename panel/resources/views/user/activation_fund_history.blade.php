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
                            <li class="breadcrumb-item active" aria-current="page">Activation Fund History</li>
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
                        <th>Sr.No.</th>
                        <th>Package Name</th>
                        <th>Amount</th>
                       
                        <th>
                            Transaction Hash
                        </th>
                        <th>Date</th>
                        <th>Status</th>
                </tr>
                    </thead>
             <tbody>
                 @php
                 $i=1;
                 @endphp
                @foreach($user_package as $user_packages)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ DB::table('package')->where('id', $user_packages->package_id)->pluck('name')->first() }}</td>
                    <td>{{Helper::get_currency()}}{{$user_packages->amount}}</td>
                 
                 
                    <td>
                         @if($user_packages->transaction_hash)
                              <a class="btn btn-sm btn-success" target="_blank" href="https://bscscan.com/tx/{{ $user_packages->transaction_hash }}"> View Transaction</a>
                         @else
                            -
                         @endif
                        
                    </td>
                
                   
                    <td>{{date("d-M-Y",strtotime($user_packages->created_at))}}</td>
                    <td>@if($user_packages->status=="pending")<span style="color:red;">Pending</span>@else <span style="color:green;">Approved</span>@endif</td>
                </tr>
                @endforeach

             </tbody>
                        </table>
                
            </div>
            <!--/ Scrollable -->

          </div>
          <!-- / Content -->
            </div>
        </div>
    </div>
    <!--end page wrapper -->
@endsection
