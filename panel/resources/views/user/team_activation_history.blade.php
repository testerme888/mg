@extends('user.layouts.main')
@section('mains')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Dashboard</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Team Activation History</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <div id="example_wrapper" class="dataTables_wrapper no-footer" style="padding: 14px;">
                        <table class="table table-bordered dataTable no-footer" id="example" aria-describedby="example_info">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name / User ID</th>
                                    <th>Package Name</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @forelse($user_package as $up)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>
                                            <strong>{{ $up->user_name }}</strong><br>
                                            <span class="badge rounded-pill text-info bg-light-info p-2 text-uppercase px-3">
                                                {{ $up->user_userid }}
                                            </span>
                                        </td>
                                        <td>{{ $up->package_name }}</td>
                                        <td>${{ number_format($up->amount, 2) }}</td>
                                        <td>{{ date("d-M-Y", strtotime($up->created_at)) }}</td>
                                        <td>
                                            @if($up->status == "pending")
                                                <span class="badge bg-danger">Pending</span>
                                            @elseif($up->status == "approved")
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($up->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No team activation history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
