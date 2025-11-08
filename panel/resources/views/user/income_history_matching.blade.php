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
                            <li class="breadcrumb-item active" aria-current="page">Trading bonus Income</li>
                        </ol>
                    </nav>
                </div>
                
            </div>
            <!--end breadcrumb-->
           
                 
                <div class="card">
              <div class="table-responsive text-nowrap">
                         <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";>
                    
                        <table class="table dataTable no-footer" id="example" aria-describedby="example_info">  
                            <thead>
                                <tr class="table-dark">
                                    <th>Sr No</th>
                                    <th>Joined User Name</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                    <th>Total Amount</th>
                                    <th>Lapse Amount</th>
                                    <th>Received Amount</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($matchingIncomes as $d)
                                
                                    @php    
                                        $totalIncomesGenerated = DB::table('income_history')->where('matching_history_id', $d->id)->where('received_user', Auth::id())->count();
                                        $incomes = DB::table('income_history')->where('matching_history_id', $d->id)->where('received_user', Auth::id())->get();
                                        $totalIncomesGained = DB::table('income_history')->where('matching_history_id', $d->id)->where('received_user', Auth::id())->sum('amount');
                                        $totalIncomesLapse = DB::table('income_history')->where('matching_history_id', $d->id)->where('received_user', Auth::id())->sum('laps_amount');
                                    @endphp
                                
                                    <tr>
                                        <td>{{ $loop->iteration }}.</td>
                                        <td class="text-enter">{{ $d->first_name }}  {{ $d->last_name }}
                                            <br/> <span class="badge bg-gradient-quepal text-white shadow-sm w-auto">{{ $d->userid }}</span>
                                        </td>
                                        
                                        <td>
                                            <small class="text-center w-100">{{ $totalIncomesGenerated }} / {{ DB::table('package')->value('total_matching_count') }}</small>
                                        </td>
                                        <td>
                                             @if($d->credit_debit=="faild")
                                             <span class="badge bg-danger">{{ucfirst($d->credit_debit)}}</span>
                                             @else
                                            @if($d->payment_status=="paid")
                                            <span class="badge bg-success">Paid</span>
                                            @else
                                              <span class="badge bg-warning">On Going</span>
                                            @endif
                                            @endif
                                           
                                        </td>
                                        <td style="color:#cba400">{{Helper::get_currency()}}{{number_format($d->amount,2,'.','') }}</td>
                                        <td style="color:#f02121">{{Helper::get_currency()}}{{number_format($d->laps_amount) }}</td>
                                        <td style="color:#1dcb00">{{Helper::get_currency()}}{{number_format($totalIncomesGained,2,'.','') }}</td>
                                        <td>
                                            @if($d->credit_debit=="credit")
                                            <span class="badge bg-success">{{ucfirst($d->msg)}}</span>
                                            @else
                                              <span class="badge bg-danger">{{ucfirst($d->msg)}}</span>
                                            @endif
                                        </td>
                                        <td> 
                                         @if($d->credit_debit=="faild")
                                           <button class="btn btn-sm btn-dark " disabled>View</button> 
                                         @else
                                           <button class="btn btn-sm btn-dark "  data-bs-toggle="modal" data-bs-target="#gool{{ $loop->iteration }}">View</button> 
                                         @endif
                                          
                                        
                                        <div class="modal fade" id="gool{{ $loop->iteration }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                          <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                              <div class="modal-header bg-dark text-light">
                                                <h1 class="modal-title fs-5 text-light" id="exampleModalLabel">Summery</h1>
                                                <button type="button" class="btn-close text-light" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body p-0">
                                                
                                                  <div class="table-responsive text-nowrap">
                                                         <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";>
                                                    
                                                        <table class="table dataTable no-footer" id="modal_datatable" aria-describedby="example_info">  
                                                            <thead>
                                                                <tr class="table-dark">
                                                                    <th>Sr No</th>
                                                                    <th>Amount</th>
                                                                    <th>Lapse Amount</th>
                                                                    <th>Status</th>
                                                                    <th>Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $i = 1;
                                                                @endphp
                                                                @foreach ($incomes as $income)
                                                                <tr>
                                                                    <td>{{ $loop->iteration}}</td>
                                                                    <td>{{ Helper::get_currency() }}{{ $income->amount}}</td>
                                                                    <td>{{ Helper::get_currency() }}{{ $income->laps_amount}}</td>
                                                                    <td>
                                                                        @if($income->amount > 0 &&  $income->laps_amount <= 0)
                                                                            <span class="text-success"> Paid </div>
                                                                        @elseif($income->amount > 0 && $income->laps_amount > 0)
                                                                           <span class="text-primary"> Partially Paid </div>
                                                                        @else
                                                                            <span class="text-danger"> Lapse </div>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $income->date}}</td>
                                                                </tr>
                                                                @endforeach
                                                                
                                                                
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                                
                                                
                                              </div>
                                              <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">Close</button>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                            
                                            
                                        </td>
                                        <td>{{date('d-M-Y', strtotime($d->created_at)); }}</td>
                                        
                                        
                                        
                                        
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
