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
                            <li class="breadcrumb-item active" aria-current="page">First Team Matching Income</li>
                        </ol>
                    </nav>
                </div>
                
            </div>
            <!--end breadcrumb-->
            
                <div class="card">
                    <div class="card-header bg-dark text-light">
                        First Team Matching Incomes
                    </div>
                    
                    <div class="container mt-3">
                        <div class="mb-2 px-2 fs-6 py-2 border" style="width: fit-content;"><strong>Per Group = </strong> 10 Pair matching</div>
                    </div>
                    
              <div class="table-responsive text-nowrap">
                    
                         <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";> 
                        <table class="table dataTable no-footer" id="example" aria-describedby="example_info">  
                            <thead>
                                <tr class="table-dark">
                                    <th>Sr No</th>
                                    <th>Group</th>
                                    <th>Total Amount</th>
                                    <th>Date</th>
                                    <th>View Month Wise</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php   $i = 1;  @endphp
                                @foreach ($incomes as $d)
                                    <tr>
                                    <td>{{ $i++ }}</td> 
                                    <td>Group - {{ $loop->iteration }}</td> 
                                    <td style="color:green">{{Helper::get_currency()}}{{number_format($d->amount,2,'.','') }}</td>
                                    <td>{{date('d-M-Y', strtotime($d->created_at)); }}</td>
                                    <td>
                                        <a href="{{ route('group-team-matching-list.show', $d->group_id) }}" class="btn btn-dark btn-sm">View Monthly Incomes</a>
                                    </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end page wrapper -->
@endsection
