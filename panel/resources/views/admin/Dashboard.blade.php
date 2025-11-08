@extends('admin.layouts.main')
@section('pageTitle', 'DASHBOARD')
@section('mains')
<style>
    .yes {
    background: linear-gradient(to right, #c10e36, #1f1c1b)!important;
}

.card-header {
    background:#573706  !important
}
.card, .card-body, .page-content {
    background: #101010 !important; /* solid dark background */
    border-radius: 8px;
}

/* white text for table cells or any element using .whitetd */
.whitetd {
    color: #fff !important;
}

</style>

    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content">
            <div class="card">
				<div class="card-header bg-info">
				    <h6 class="mb-0 text-light">Show Data in Graph</h6>
				</div></br>
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-2 px-3">
                       <div class="">
                           <h2 class="text-white">Top Earners</h2>
                           <canvas id="myChart"></canvas>
                       </div>
                       <div class="">
                           <h2 class="text-white">Recent Joiners</h2>
                           <canvas id="recentChart"></canvas>
                       </div>
		        </div>
		      </div>
		  <div class="card">
				<div class="card-header bg-info">
				    <h6 class="mb-0 text-light">Team Summary</h6>
				</div></br>
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 px-3">
				    <div class="col">
					    <div class="card radius-10 bg-info">
					        <a href="{{ route('user-list') }}"> 
							    <div class="card-body">
								    <div class="d-flex align-items-center">
									    <div>
									        <p class="mb-0 text-white">Total No of Users</p>
										    <h4 class="my-1 text-white">{{Helper::no_of_record('user')}}</h4>
									    </div>
									    <div class="widgets-icons bg-white text-black ms-auto"><i class="bx bxs-group"></i></div>
								    </div>
							    </div>
							</a>
						</div>
					</div>
				    <div class="col">
				        <div class="card radius-10 bg-success">
				            <a href="{{ route('active_user_list') }}">
							    <div class="card-body">
								    <div class="d-flex align-items-center">
									    <div>
										    <p class="mb-0 text-white">Total Active Users</p>
										    @php
                                                $data2 = DB::table('user_package')->where('status','=','approved')->groupBy('user_id')->get();
                                                $data=count($data2);
                                            @endphp
										    <h4 class="my-1 text-white">{{$data}}</h4>
									    </div>
									    <div class="widgets-icons bg-white text-black ms-auto"><i class="bx bxs-user-check"></i></div>
								    </div>
							    </div>
							</a>
					    </div>
					</div>
                    <div class="col">
				        <div class="card radius-10 bg-danger">
						    <div class="card-body">
							    <a href="{{ route('inactive_user_list') }}">
								    <div class="d-flex align-items-center">
									    <div>
										    <p class="mb-0 text-white">Total Inactive Users</p>
										    <h4 class="my-1 text-white"> {{Helper::no_of_record('user')-$data}}</h4>
									    </div>
									    <div class="widgets-icons bg-white text-black ms-auto"><i class="bx bxs-user-minus"></i></div>
								    </div>
							    </a>
						    </div>
					    </div>
	                </div>
		        </div>
		  </div>
			    <div class="card">
		            <div class="card-header bg-info">
			            <h6 class="mb-0 text-light">Business Summary</h6>
		            </div></br>
		            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 px-3">
		                <div class="col">
                            <div class="card radius-10 bg-info">
                                <a href="{{route('total_collection')}}">
                                    <div class="card-body">
								        <div class="d-flex align-items-center">
									        <div>
										        <p class="mb-0 text-white">Total Collection</p>
										        @php
                                                    $total_collections= DB::table('user_package')->where('status','approved')->sum('amount');
                                                @endphp
										        <h4 class="my-1 text-white">{{Helper::get_currency()}}{{$total_collections}}</h4>
										        <!--<p class="mb-0 font-13 text-white"><i class="bx bxs-up-arrow align-middle"></i>$24 from last week</p>-->
									        </div>
									        <div class="widgets-icons bg-white text-black ms-auto"><i class="bx bx-dollar"></i></div>
								        </div>
							        </div>
							    </a>
							</div>
						</div>
						<div class="col">
				            <div class="card radius-10 bg-danger">
							    <div class="card-body">
								    <div class="d-flex align-items-center">
									    <div>
										    <p class="mb-0 text-white">Total Distribution</p>
										    @php
                                                $distribution = DB::table('income_history')->where('credit_debit','credit')->sum('amount');
                                            @endphp
										    <h4 class="my-1 text-white">{{$distribution}}</h4>
									    </div>
									    <div class="widgets-icons bg-white text-black ms-auto"><i class="bx bx-dollar"></i></div>
								    </div>
							    </div>
					        </div>
					    </div>
                        <div class="col">
                            <div class="card radius-10 bg-success">
    							<div class="card-body">
    								<div class="d-flex align-items-center">
    									<div>
    										<p class="mb-0 text-white">Total Profit</p>
    										<h4 class="my-1 text-white">{{Helper::get_currency()}}{{ $total_collections-$distribution}}</h4>
    										<!--<p class="mb-0 font-13 text-white"><i class="bx bxs-down-arrow align-middle"></i>$34 from last week</p>-->
    									</div>
    									<div class="widgets-icons bg-white text-black ms-auto"><i class="bx bx-dollar"></i></div>
    								</div>
    							</div>
						    </div>
                        </div>
                    </div>
                </div>
                {{--<div class="card">
		            <div class="card-header bg-info">
			            <h6 class="mb-0 text-light">Income Summary</h6>
		            </div></br>
    		        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-2 px-3">
    		            <div class="col">
                        <div class="card radius-10 bg-info">
                              <div class="card-body">
                                   @php
                                   $total_roi_income=DB::table('income_history')->where("type","direct_matching")->where("credit_debit","credit")->sum('amount');
              
                              @endphp
    								<div class="d-flex align-items-center">
    									<div>
    										<p class="mb-0 text-white">Total Direct Matching Income</p>
    										<h4 class="my-1 text-white">{{Helper::get_currency()}}{{ number_format($total_roi_income,2, '.' ,'')}}</h4>
    										<!--<p class="mb-0 font-13 text-white"><i class="bx bxs-up-arrow align-middle"></i>$24 from last week</p>-->
    									</div>
    									<div class="widgets-icons bg-white text-white ms-auto"><i class="bx bxs-wallet"></i>
    									</div>
    								</div>
    							</div>
    							</div>
    							</div>
    					<div class="col">
                            <div class="card radius-10 bg-info">
                                <div class="card-body">
                                    @php
                                        $total_matching_income=DB::table('income_history')->where("type","team_matching")->where("credit_debit","credit")->sum('amount');
                                    @endphp
            						<div class="d-flex align-items-center">
            							<div>
            							    <p class="mb-0 text-white">Total Team Matching Income</p>
            								<h4 class="my-1 text-white">{{Helper::get_currency()}}{{ number_format($total_matching_income,2, '.' ,'')}}</h4>
            								<!--<p class="mb-0 font-13 text-white"><i class="bx bxs-up-arrow align-middle"></i>$24 from last week</p>-->
            							</div>
            							<div class="widgets-icons bg-white text-white ms-auto"><i class="bx bxs-wallet"></i>
            							</div>
            						</div>
            					</div>
        				    </div>
    			        </div>
                        <div class="col">
                            <div class="card radius-10 bg-success">
        					    <div class="card-body">
        							@php
                                        $total_level_income=DB::table('income_history')->where("type","level")->where("credit_debit","credit")->sum('amount');
                                    @endphp
        							<div class="d-flex align-items-center">
        								<div>
        									<p class="mb-0 text-white">Total Level Income</p>
        									<h4 class="my-1 text-white">{{Helper::get_currency()}}{{number_format($total_level_income,2, '.' ,'')}}</h4>
        									<!--<p class="mb-0 font-13 text-white"><i class="bx bxs-up-arrow align-middle"></i>$34 from last week</p>-->
        								</div>
        								<div class="widgets-icons bg-white text-black ms-auto"><i class="bx bxs-wallet"></i></div>
        							</div>
        						</div>
        					</div>
        				</div> 
                        <div class="col">
                            <div class="card radius-10 bg-danger">
                                @php
                                    $total_club_income=DB::table('income_history')->where("type","trading_bonus")->where("credit_debit","credit")->sum('amount');
                                @endphp
    						    <div class="card-body">
    							    <div class="d-flex align-items-center">
    									<div>
    										<p class="mb-0 text-white">Total Trading bonus Income</p>
    										<h4 class="my-1 text-white">{{Helper::get_currency()}} {{number_format($total_club_income,2, '.' ,'')}}</h4>
    										<!--<p class="mb-0 font-13 text-white"><i class="bx bxs-down-arrow align-middle"></i>$34 from last week</p>-->
    									</div>
    									<div class="widgets-icons bg-white text-black ms-auto"><i class="bx bxs-wallet"></i>
    									</div>
    							    </div>
    						    </div>
    					    </div>
                        </div> 
                    </div>
                </div>--}}

<div class="row">
        <div class="col-md-6">
            <div class="card radius-10">
                <div class="card-header bg-warning">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0 text-light">Top Earners 

                            <!--<img src="{{ Storage::url('app/public/earner.gif')}}" height='30' width='30'>   -->
                               <img src="{{route('show_product_image','earner.gif')}}" height='30' width='30'>   
                            </h6>

                            
             

</div>
                        <div class="dropdown ms-auto text-white">
                            <a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i
                                    class='bx bx-trophy font-22 text-light'></i>
                            </a>
                            <!--<ul class="dropdown-menu">-->
                            <!--    <li><a class="dropdown-item" href="javascript:;">Action</a>-->
                            <!--    </li>-->
                            <!--    <li><a class="dropdown-item" href="javascript:;">Another action</a>-->
                            <!--    </li>-->
                            <!--    <li>-->
                            <!--        <hr class="dropdown-divider">-->
                            <!--    </li>-->
                            <!--    <li><a class="dropdown-item" href="javascript:;">Something else here</a>-->
                            <!--    </li>-->
                            <!--</ul>-->
                        </div>
                    </div>
                </div>
            
                <div class="card-body">
                    <div class="table-responsive">
                        <table  class="table table-striped table-bordered text-white" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Name</th>
                                   <th>User Id</th>
                                    <th>Income </th>
                                     
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $i = 1;
                                $top_earners = Helper::top_earners();
                                $topEarners = [];
                            @endphp
                            
                            @foreach ($top_earners as $d)
                                @php
                                    $id_find = DB::table('user')->where('userid', $d->userid)->first();
                                    $profit = DB::table('income_history')
                                        ->where('received_user', $id_find->id)
                                        ->sum('profit');
                                @endphp
                            
                                @if ($id_find->role == "user")
                                    <tr>
                                        <td class="whitetd">{{ $i++ }}</td>
                                        <td class="whitetd">{{ $d->first_name }} {{ $d->last_name }}</td>
                                        <td>
                                            <span class="badge bg-gradient-quepal text-white shadow-sm w-100">
                                                {{ $d->userid }}
                                            </span>
                                        </td>
                                        <td class="whitetd">{{ Helper::get_currency() }}{{ round($d->sum, 2) }}</td>
                            
                                        @php
                                            // Prepare data for chart
                                            $userData = [
                                                'name' => $d->first_name . ' ' . $d->last_name,
                                                'userid' => $d->userid,
                                                'amount' => round($d->sum, 2)
                                            ];
                            
                                            // push into array correctly
                                            $topEarners[] = $userData;
                                        @endphp
                                    </tr>
                                @endif
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card radius-10">
                <div class="card-header bg-warning text-white">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0 text-light">Recent Joiners  </h6>
                        </div>
                        <div class="dropdown ms-auto text-white">
                            <a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i
                                    class='bx bx-user-pin font-22 text-light'></i>
                            </a>
                            <!--<ul class="dropdown-menu">-->
                            <!--    <li><a class="dropdown-item" href="javascript:;">Action</a>-->
                            <!--    </li>-->
                            <!--    <li><a class="dropdown-item" href="javascript:;">Another action</a>-->
                            <!--    </li>-->
                            <!--    <li>-->
                            <!--        <hr class="dropdown-divider">-->
                            <!--    </li>-->
                            <!--    <li><a class="dropdown-item" href="javascript:;">Something else here</a>-->
                            <!--    </li>-->
                            <!--</ul>-->
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-white">
                        <table  class="table table-striped table-bordered text-white" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Name</th>
                                    <th>User Id</th>
                                    <th>Joined On</th>
                                    <th> Status</th>


                                </tr>
                            </thead>
                            <tbody>
                               @php
                               use Carbon\Carbon;
                                    $i = 1;
                                    $recent_joiners = Helper::recent_joiners();
                                    $userData = DB::table('user')->where("role","user")->latest()->take(10)->get();
                                    
                                    
                                        $months = [];
                                        $monthLabels = [];
                                        for ($i = 3; $i >= 0; $i--) {
                                            $dt = Carbon::now()->subMonths($i);
                                            $months[] = $dt->format('Y-m');        // for DB query
                                            $monthLabels[] = $dt->format('M');     // for chart labels
                                        }
                                    
                                        $userCounts = [];
                                    
                                        foreach ($months as $month) {
                                            $count = DB::table('user')
                                                ->where('role', 'user')
                                                ->whereYear('created_at', substr($month, 0, 4))
                                                ->whereMonth('created_at', substr($month, 5, 2))
                                                ->count();
                                    
                                            $userCounts[] = $count;
                                        }
                                @endphp
                                
                                @foreach ($userData as $rj)
                                    <tr>
                                        <td class="whitetd">{{ $i++ }}</td>
                                        <td class="whitetd">{{ $rj->first_name }} {{ $rj->last_name }}</td>
                                        <td>
                                            <span class="badge bg-gradient-quepal text-white shadow-sm w-100">
                                                {{ $rj->userid }}
                                            </span>
                                        </td>
                                
                                        <td class="whitetd">{{ Helper::formatted_date($rj->created_at) }}</td>
                                
                                        @php
                                            $active_inactive = DB::table('user_package')
                                                ->where('user_id', $rj->id)
                                                ->where('status', 'approved')
                                                ->first();
                                        @endphp
                                
                                        @if(empty($active_inactive))
                                            <td style="color:red"><b>Inactive</b></td>
                                        @else
                                            <td style="color:green"><b>Active</b></td>
                                        @endif
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
  
        const ctx = document.getElementById('myChart').getContext('2d');
        
        const topEarners = @json($topEarners); // Convert PHP array to JS
        
        // Function to get dynamic months
        function getDynamicMonths() {
          const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                              "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
          const currentDate = new Date();
          const currentMonthIndex = currentDate.getMonth(); // 0-11
          const months = [];
        
          // 3 previous months
          for (let i = 3; i > 0; i--) {
            const month = (currentMonthIndex - i + 12) % 12;
            months.push(monthNames[month]);
          }
        
          // current month
          months.push(monthNames[currentMonthIndex]);
        
          // next month
          const nextMonth = (currentMonthIndex + 1) % 12;
          months.push(monthNames[nextMonth]);
        
          return months;
        }
        
        const months = getDynamicMonths();
        
        // Define some preset colors
        const colors = ['cyan', 'orange', 'lightgreen', 'deeppink', 'yellow', 'violet', 'aqua'];
        
        // Build datasets dynamically from topEarners
        const datasets = topEarners.map((user, index) => ({
          label: `${user.name} (${user.userid})`,
          data: Array.from({ length: months.length }, () => user.amount), // same amount repeated
          borderColor: colors[index % colors.length],
          backgroundColor: `${colors[index % colors.length]}33`, // transparent fill
          fill: true,
          tension: 0.4,
          borderWidth: 2,
          borderCapStyle: 'round',
          pointRadius: 4,
          pointStyle: 'circle'
        }));
        
        const data = {
          labels: months,
          datasets: datasets
        };
        
        const options = {
          responsive: true,
          plugins: {
            legend: {
              position: 'top',
              labels: {
                color: 'white',
                font: {
                  size: 14,
                  weight: 'bold'
                }
              }
            },
            tooltip: {
              mode: 'nearest',
              intersect: false
            }
          },
          scales: {
            x: {
              ticks: {
                color: 'white',
                font: {
                  size: 12,
                  weight: 'bold'
                }
              },
              grid: {
                display: false
              }
            },
            y: {
              beginAtZero: true,
              ticks: {
                color: 'white',
                font: {
                  size: 12,
                  weight: 'bold'
                }
              },
              grid: {
                color: 'gray',
                borderDash: [5, 5]
              }
            }
          }
        };
        
        new Chart(ctx, {
          type: 'line',
          data: data,
          options: options
        });

    
   $(function() {

    // Get data from Laravel
    const months = @json($monthLabels);       // ["Aug", "Sep", "Oct", "Nov"]
    const monthlyCounts = @json($userCounts); // [5, 8, 12, 10]

    const ctx = document.getElementById('recentChart').getContext('2d');
    const data = {
        labels: months,
        datasets: [{
            label: 'Users Joined',
            data: monthlyCounts,
            borderColor: 'cyan',
            backgroundColor: 'cyan35',
            fill: true,
            tension: 0.4,
            borderWidth: 2,
            pointRadius: 5,
            pointStyle: 'circle'
        }]
    };

    const options = {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    color: 'white',
                    font: { size: 14, weight: 'bold' }
                }
            },
            tooltip: {
                mode: 'nearest',
                intersect: false
            }
        },
        scales: {
            x: {
                ticks: { color: 'white', font: { size: 12, weight: 'bold' } },
                grid: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { color: 'white', font: { size: 12, weight: 'bold' } },
                grid: { color: 'gray', borderDash: [5, 5] }
            }
        }
    };

    new Chart(ctx, {
        type: 'line',
        data: data,
        options: options
    });

});


  </script>

      
    <!--end page wrapper -->
@endsection
