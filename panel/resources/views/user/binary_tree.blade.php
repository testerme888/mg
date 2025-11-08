@extends('user.layouts.main')
@section('mains') 

<script src="https://code.jquery.com/jquery-1.12.4.min.js"> 
</script> 
<script src="{{asset('tree-assets/js/jquery-ui-1.10.4.custom.min.js')}}"></script>
 
<style> 
/* button{ 
 color: white !important;
}
  button:hover{
    color:black !important;
  } */
  
  
  tr,td,th{
      
      align:center;
      text-align:center;
      /*text-transform:uppercase;*/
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

td:before, td:after {
	content: "";
	width: 100%;
	height: 100%;
 
	background:#E5F0FC;
	position: absolute;
	top: 0;
	left: 0;
	opacity: 0;
	z-index: -1;
	transform: scale(0.1);
	transform-origin: left top 0;
	transition: all 0.3s ease 0s;
}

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

.bredcrumbs a{
    /*margin-top: 10px;*/
    /*margin-bottom: 20px;*/
    font-size: 18px;
    color: #383845db;
    padding:5px 10px;
    border: 1px solid #d6d6d6;
    border-radius: 20px;
    background: white;
}

.dashed-border{
    border: 3px dashed #9c87fd;
}

.tree-container{
}

.circle{
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #ff6e6e;
    
}
.circle.first{
    background: #FFA500;
}
.circle.second{
    background: #4ad075;
}
.circle.third{
    background: #7aa2ff;
}
.circle.rebirth{
    background: white;
    border: 2px dashed #d91b1b;
}
.tree-container .user-img{
    height: 50px;
    width: 50px;
}
.user-data-popover-blue{
  --bs-popover-border-color: #7aa2ff;
  --bs-popover-header-bg: #7aa2ff;
   --bs-popover-header-color: white;
  --bs-popover-body-padding-x: 1rem;
  --bs-popover-body-padding-y: .5rem;
}
.user-data-popover-green{
  --bs-popover-border-color: #4ad075;
  --bs-popover-header-bg: #4ad075;
   --bs-popover-header-color: white;
  --bs-popover-body-padding-x: 1rem;
  --bs-popover-body-padding-y: .5rem;
    min-width:430px;
  
}
.user-data-popover-yellow{
  --bs-popover-border-color: #FFA500;
  --bs-popover-header-bg: #FFA500;
   --bs-popover-header-color: white;
  --bs-popover-body-padding-x: 1rem;
  --bs-popover-body-padding-y: .5rem;
   min-width:430px;
}
.user-data-popover-red{
  --bs-popover-border-color: #ff6e6e;
  --bs-popover-header-bg: #ff6e6e;
   --bs-popover-header-color: white;
  --bs-popover-body-padding-x: 1rem;
  --bs-popover-body-padding-y: .5rem;
    min-width:430px;
}
  </style>
    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content" id='page-content'>
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Dashboard</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Binary Tree</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <hr /> 
              @if(!empty($upline))
                   <div class='py-2 bredcrumbs d-flex align-items-center flex-wrap gap-1 mb-3' >
                      
                    @foreach($upline as $parent)
                       <a href="?user_id={{ $parent?->userid }}">{{ $parent?->userid }}</a>
                       ➜    
                   @endforeach
                       <a href="?user_id={{ $current_userid }}">{{ $current_userid }}</a>
                   </div>
              
                @endif  
                 <!-- Scrollable -->
            <div class="card" > 
        <div class="card-header text-white bg-dark">
            <h5 class="mb-0 text-white">Binary Tree</h5>
                 
       </div>
                    
                   
                <div class="color-sidebar sidebarcolor8 color-header headercolor2">
                                <div class="4" style="text-align:center;">
                                <div class="row">
                                    
                                    @if(!empty($metadata) && false)
                                    <div class="col-12">
                                        <div class="table-responsive text-nowrap">
                                        <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px" ;="">
                                            <table class="table  table-bordered" aria-describedby="example_info">
                                                <tbody><tr>
                                                    <th colspan="2">
                                                        <h5>TOTAL DOWNLINE</h5>
                                                    </th>
                                                    <td colspan="2">
                                                        <h5>{{ $metadata['total'] }}</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Total Left Member</th>
                                                    <td>{{ $metadata['left'] }}</td>
                                                    <th>Total Right Member</th>
                                                    <td>{{ $metadata['right'] }}</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    </div>
                                    
                                    @endif
                                    <div class="col-md-4">
                                        <div class="container mt-3">
                                            <form action="" method="get">
                                            <div class="d-flex justify-content-center">
                                                <div class="search-box position-relative w-100" style="max-width: 500px;">
                                                    <input type="text" class="form-control rounded-pill ps-5 pe-5 text-uppercase" name="search"  value="{{ request()->search }}" placeholder="Search...">
                                                    <input type="hidden" class="form-control rounded-pill ps-5 pe-5 text-uppercase" name="prev_search"  value="{{ request()->search ?? (request()->user_id ?? Auth::id()) }}" placeholder="Search...">
                                                    <input type="hidden" class="form-control rounded-pill ps-5 pe-5 text-uppercase" name="user_id"  value="{{ request()->user_id }}" placeholder="Search...">
                                                    <i class='bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted'></i>
                                                    <i class='bx bx-x position-absolute top-50 end-0 translate-middle-y me-3 text-muted cursor-pointer' style="cursor:pointer;" onclick="clearSearch()"></i>
                                                </div>
                                                <button class="btn btn-sm btn-dark ms-2 d-flex align-items-center justify-content-center"><i class='bx bx-search me-1'></i> Search</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-md-8 ">
                                        <div class="d-flex pt-2 ms-auto gap-2 mt-3 w-100 flex-wrap align-items-center" style="margin-left:-25px;">
                                            <div class="circle second"></div>
                                            <div class="me-2">Active</div>
                                            <div class="circle"></div>
                                            <div class="me-2">Inactive</div>
                                        </div>
                                    </div>
                            </div>
                            
                            <div id="orgChartContainer">
                                <div id="orgChart"></div>
                                </div></br>
            </div>
                <center style="overflow: auto">
                <div id="tree" class="table-responsive tree-container" style="padding: 14px;">
                
                @if(!empty($level_users))
                <table class="table table-bordered" style="width:100%;">
                    @forelse ($level_users as $level => $users)
                        <tr>
                            <td colspan="{{ pow(2, count($level_users) - $level) }}">
                                <div class="d-flex justify-content-around">
                                    @foreach ($users as $index => $user)
                                        <div class="text-center" style="min-width: 100px;">
                                            @if ($user)
                                                @php
                                                    $images = [
                                                        0 => 'red',
                                                        1 => 'green',
                                                        2 => 'green',
                                                        3 => 'blue'
                                                     ];
                                                @endphp
                                            
                                            
                                                <img src="{{ (Storage::exists('profileupload/' . $user->image) && $user->image)?Storage::url('app/profileupload/').$user->image : asset('tree-assets/Images/user-icon.png') }}"
                                                    width="60" height="60" class="img-fluid user-img user-popover rounded-circle "
                                                    data-user-id="{{ $user->user_id }}"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="hover focus"
                                                    data-bs-custom-class="user-data-popover-{{ (!empty($user->package) ? ($images[$user->package] ?? 'black') : $images[0]) }}"
                                                    data-bs-html="true"
                                                    title="Loading..."
                                                    data-bs-content="Loading..."
                                                 >
                                                 <!-- {{ $user->package == 3 ? 'dashed-border' : '' }} -->
                                                <br>
            
                                                <span class="fw-semibold">  {{ $user->first_name . ' ' . $user->last_name }}</span> <br>
                                               
                                                @php
                                                    $user_color = !empty($user->package) ? ($colors[$user->package] ?? 'black') : $colors[0];
                                                @endphp
            
                                                <b>
                                                    @if ($user)
                                                        <a href="?user_id={{ $user->userid }}" style="color: {{ $user_color }}">
                                                          {{ $user->userid}}
                                                        </a>
                                                    @else
                                                        <a href="?user_id={{ $user->userid }}" style="color: red">
                                                            N/A
                                                        </a>
                                                    @endif
                                                </b>
                                            @else
                                                {{-- Placeholder for empty user --}}
                                                <img src="{{ asset('tree-assets/Images/user-icon.png') }}" width="60" height="60" style="filter: grayscale(1);" class="img-fluid rounded-circle" title="Currently Empty">
                                                <br>
                                                @if($level==0) 
                                                 <span style="color: #999;">Empty</span>
                                                 
                                                @else
                                                    @php 
                                                        $parentLocation = $index % 2 != 0 ? (floor($index/2)) : ($index/2) ;
                                                        $position = $index % 2 == 0 ? 'left' : 'right' ;
                                                    @endphp
                                                    
                                                    @if(empty($level_users[$level-1][$parentLocation]))
                                                         <span style="color: #999;">Empty</span>
                                                    @else
                                                    <a href='{{ url("/") }}/user_registers/786{{Auth::user()->id}}23/{{$position}}' style="color: #fa8b2a;font-weight:bold;">+ADD</a>
                                                    @endif
                                                @endif
                                               
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
            
                        @if ($level < count($level_users) - 1)
                            <tr>
                                <td colspan="{{ pow(2, count($level_users) - $level) }}" class="d-flex justify-content-around">
                                    @for($i = 0; $i < pow(2, $level); $i++)
                                        <img src="{{ asset('tree-assets/lines/line.png') }}" height="60" style="max-width: 100%;{{ $level > 1 ? 'width: 110px;height: 45px;' : '' }}">
                                    @endfor
                                </td>
                            </tr>
                        @endif
                    @empty
                    <div class="d-flex flex-column gap-2 align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 32 32"><path fill="#7cb342" d="M4 4h10v6H4zm16 10h10v6H20zm0 8h10v6H20zm-4-4v-2h-6v-4H8v14h8v-2h-6v-6z"/></svg>
                        <p class="fw-bold fs-4 text-secondary">Search Not Found</p>
                    </div>
                        
                    @endforelse
                </table>
                @else
                 <div class="d-flex flex-column gap-2 align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 32 32"><path fill="#7cb342" d="M4 4h10v6H4zm16 10h10v6H20zm0 8h10v6H20zm-4-4v-2h-6v-4H8v14h8v-2h-6v-6z"/></svg>
                        <p class="fw-bold fs-4 text-secondary">Search Not Found In Downline</p>
                        
                        <a class="btn btn-dark btn-sm d-flex align-items-center justify-content-center"
                            href="{{ route('binary-tree') }}?search={{ request()->prev_search }}&user_id={{ Auth::user()->userid }}"
                        ><i class='bx bx-left-arrow-alt me-1'></i>Go Back</a>
                    </div>
                
                @endif
            </div>

            <!--/ Scrollable -->
            </center>
           
            </div>
        </div>
    </div>
    <!--end page wrapper -->
     <script>
function clearSearch() {
    document.querySelector('.search-box input').value = '';
}


</script>
<!--<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>-->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const allowList = bootstrap.Tooltip.Default.allowList;
      allowList.table = [];
      allowList.thead = [];
      allowList.tbody = [];
      allowList.tr    = [];
      allowList.th    = [];
      allowList.td    = [];
    
    const popoverTriggerList = [].slice.call(document.querySelectorAll('.user-popover'));

    popoverTriggerList.forEach(function (el) {
        let popover = new bootstrap.Popover(el, {
            trigger: 'hover focus',
            html: true,
            title: 'Loading...',
            content: 'Loading...',
            placement: 'auto'
        });

        el.addEventListener('show.bs.popover', function () {
            const userId = el.getAttribute('data-user-id');

            if (el.getAttribute('data-loaded') === 'true') return;

            fetch(`/user/binary-tree/metadata/${userId}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'x-csrf-token': "{{ csrf_token() }}"
                }
            })
            .then(response => response.json())
            .then(data => {
                console.table(data);
                
              const content = `
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th>Left Users</th><td>${data.left}</td>
                                <th>Right Users</th><td>${data.right}</td>
                                <th>Total</th><td>${data.total}</td>
                            </tr>
                            <tr>
                                <th>Left Direct</th><td>${data.left_direct}</td>
                                <th>Right Direct</th><td>${data.right_direct}</td>
                                <th>Total Direct</th><td>${data.total_direct}</td>
                            </tr>
                            <tr>
                                <th>Left Active</th><td>${data.left_active}</td>
                                <th>Right Active</th><td>${data.right_active}</td>
                                <th>Total Active</th><td>${data.total_active}</td>
                            </tr>
                            <tr>
                                <th>Left Inactive</th><td>${data.left_inactive}</td>
                                <th>Right Inactive</th><td>${data.right_inactive}</td>
                                <th>Total Inactive</th><td>${data.total_inactive}</td>
                            </tr>
                            <tr>
                                <th>Self Business</th><td>${data.self_business}</td>
                                <th>Team Business</th><td>${data.team_business}</td>
                                <th> Self + Team</th><td>${data.self_and_team}</td>
                            </tr>
                            <tr>
                                <th>Left Business</th><td>${data.left_business}</td>
                                <th>Right Business</th><td>${data.right_business}</td>
                                <th>Total Business</th><td>${data.team_business}</td>
                            </tr>
                        </tbody>
                    </table>
                `;

                const title = `${data.userid} - ${data.name} (Sponsor ID : ${data.referral})`;

                el.setAttribute('data-loaded', 'true');
                el.setAttribute('data-bs-content', content);
                // el.setAttribute('title', title);

                if (typeof popover.setContent === 'function') {
                    popover.setContent({
                        '.popover-body': content,
                        '.popover-header': title
                    });
                }

                popover.update();
            })
            .catch(error => {
                const errMsg = 'Error loading user info';
                el.setAttribute('data-bs-content', errMsg);

                if (typeof popover.setContent === 'function') {
                    popover.setContent({
                        '.popover-body': errMsg,
                        '.popover-header': 'Error'
                    });
                }

                popover.update();
            });
        });
    });
});
</script>



@endsection
