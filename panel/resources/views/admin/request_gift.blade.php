@extends('admin.layouts.main')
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
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Request List</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <!-- Filter Card -->
                <div class="col-md-12 ">
                    <div class="card shadow-sm filter-container">
                        <div class="card-header d-flex justify-content-between align-items-center bg-dark">
                            <h6 class="mb-0 text-white"><i class="bi bi-sliders pe-1"></i> Filter</h6>
                        </div>
                        <div class="card-body py-2">
                            <form class="row">
                                <div class="col-md-3 col-sm-6">
                                    <label for="userName" class="form-label">From Date</label>
                                     <input type="date" class="form-control" id="fromDate">
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="gameName" class="form-label">To Date</label>
                                    <input type="date" class="form-control" id="toDate">
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="gameResult" class="form-label">Status</label>
                                   <select id="filt" class="form-select">
                                        <option value="all">All</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end col-sm-12 mt-2">
                                    <button type="button" class="btn btn-primary" id="downloadPdf">Download PDF</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
               
            </div>
            <div class="content-wrapper">
          <!-- Content -->
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
              <div class="table-responsive text-nowrap">
                  <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px";>
                    
                        <table class="table dataTable no-footer" id="myDataTable" aria-describedby="example_info">  
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Userid</th>
                                     <th>Name</th>
                                    <th>Address</th>
                                    <th>Status</th> 
                                    <th>Action</th> 
                                    <th style="display:none;">Raw Date</th>
                                    <th>Date</th> 
                                </tr>
                            </thead>
                            <tbody id="filterData">
                                @foreach($data as $d)
                                 <tr>
                                     <td>{{$loop->iteration}}</td>
                                     @php 
                                    $userid = DB::table('user')->where('id',$d->user_id)->first();
                                    @endphp
                                     <td>{{$userid->userid}}</td>
                                     <td>{{$userid->first_name}} {{$userid->last_name}}</td>
                                     <td>{{$d->address}}</td>
                                     <td class="statusbtn">{{$d->status}}</td>
                                     @if($d->status === 'pending')
                                     <td><button class="btn btn-primary btn-sm approvedBtn" data-id="{{$d->user_id}}">Approved</button></td>
                                     @else
                                     <td><button class="btn btn-warning btn-sm approvedBtn" data-id="{{$d->user_id}}" disabled>Approved</button></td>
                                     @endif
                                     <td style="display: none;">{{ $d->date }}</td>
                                     <td>{{ \Carbon\Carbon::parse($d->date)->format('d-m-Y')}}</td>
                                 </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
          <div class="content-backdrop fade"></div>
        </div>
        </div>
    </div> 
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{asset('/assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
       <script>
           $('.approvedBtn').on('click', function(){
               let dataId = $(this).data('id');
             $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
                $.ajax({
                    url: "{{ route('request_approved') }}", 
                    type: "POST",
                    data: {
                        id: dataId
                    },
                    success: function(response) {
                        if(response)
                        {
                            $('.approvedBtn').prop('disabled', true);
                            $('.statusbtn').text("approved");
                        }else{
                            alert("Failed")
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("Failed")
                        
                    }
                });
           })
       </script>
           <!--// Filter Date Wise-->
           
    <script>
    const tablesDateIndex = 6;
    const tablesAmountIndex = 4;
    const totalBVIndex = 7;
    var myDataTable = $('#myDataTable').DataTable();

    document.querySelector("#fromDate").addEventListener('change', filterTableWithDate);
    document.querySelector("#toDate").addEventListener('change', filterTableWithDate);
    
  
    $.fn.dataTable.ext.search.push(
        function (settings, data, dataIndex) {
            const fromDate = new Date(document.querySelector("#fromDate").value).getTime();
            const toDate = new Date(document.querySelector("#toDate").value).getTime();
            
            const adjustedFromDate = isNaN(fromDate) ? NaN : fromDate - 86400000; // 86400000 milliseconds = 1 day
        
            const cellDate = new Date(data[tablesDateIndex]).getTime();
            
            
            if (!isNaN(adjustedFromDate) && isNaN(toDate)) {
                    var condition = (cellDate >= adjustedFromDate);
                if(condition){
                    
                }
                return condition;
               
            }
            if (isNaN(adjustedFromDate) && !isNaN(toDate)) {
                   var condition = cellDate <= toDate;
                if(condition){
                    
                    
                }
                return condition;
               
            }
            if (!isNaN(adjustedFromDate) && !isNaN(toDate)) {
                var condition = cellDate >= adjustedFromDate && cellDate <= toDate;
                if(condition){
                    
                }
                return condition;
            }
            return true;
        }
    );

    filterTableWithDate();
    
    function filterTableWithDate() {
        let fromDate = document.querySelector("#fromDate");
        let toDate = document.querySelector("#toDate");
        toDate.setAttribute('max', new Date().toISOString().split('T')[0]);
        
        const fromDateValue = fromDate.value;
        const toDateValue = toDate.value;
         
        if (fromDateValue) {
            toDate.setAttribute('min', fromDateValue);
        } else {
            toDate.removeAttribute('min');
        }

        if (toDateValue) {
            fromDate.setAttribute('max', toDateValue);
        } else {
            fromDate.removeAttribute('max');
        }
    
        myDataTable.draw();
    }

    $('#filt').on('input', function(){
    let filter_data = $('#filt').val();
    let fromDate = document.querySelector("#fromDate").value;
    let toDate = document.querySelector("#toDate").value;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        url: "{{ route('request_filter') }}", 
        type: "POST",
        data: {
            id: filter_data,
            fromDate: fromDate,
            toDate: toDate
        },
        success: function(response) {
            let filtData = "";
            let serial = 1;
            if(response.length !== 0) {
                response.forEach((elm) => {
                    filtData += `
                    
                    <tr>
                        
                        <td>${serial++}</td>
                        <td>${elm.userid}</td>
                        <td>${elm.first_name}${elm.last_name ? ' ' + elm.last_name : ''}</td>
                        <td>${elm.address}</td>
                        <td>${elm.status}</td>
                        <td>
                        ${elm.status === 'pending'
                        ? `<button class="btn btn-primary btn-sm approvedBtn" data-id="${elm.user_id}">Approved</button>`
                        : `<button class="btn btn-warning btn-sm approvedBtn" data-id="${elm.user_id}" disabled>Approved</button>`
                    }
                        </td>
                        <td style="display: none;">${elm.date}</td>
                        <td>${formatDate(elm.date)}</td>
                    </tr>`;
                });
            } else {
                filtData = `<tr><td colspan="7" class="text-center">No Data Found!</td></tr>`;
            }
            $('#filterData').html(filtData);
        },
        error: function(xhr, status, error) {
            console.log("Failed");
        }
    });
});
</script> 
<script>
    document.getElementById('downloadPdf').addEventListener('click', function () {
        console.log('jbjhbhj');
    const fromDate = document.querySelector("#fromDate").value;
    const toDate = document.querySelector("#toDate").value;
    const status = document.querySelector("#filt").value;
    const params = new URLSearchParams({
        fromDate: fromDate,
        toDate: toDate,
        status: status
    });
    window.location.href = `/admin/download-pdf?${params.toString()}`;
});
</script>
<script>
    function formatDate(dateStr) {
    if (!dateStr) return '';
    const [year, month, day] = dateStr.split("-");
    return `${day}-${month}-${year}`;
}

</script>
@endsection
