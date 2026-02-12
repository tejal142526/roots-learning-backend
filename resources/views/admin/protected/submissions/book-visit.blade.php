@extends('layouts.admin.master')
@section('title', 'Book A Visit | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/datatables.css')}}">
@endsection

@section('style')@endsection

@section('breadcrumb-title')
<h3>Book A Visit</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item">Submissions</li>
<li class="breadcrumb-item">Book A Visit</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <!-- <th>Sr. No</th> -->
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Purpose Of Visit</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Query At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($submissions) && count($submissions) > 0)
                                    @foreach ($submissions as $submission)
                                        <tr>
                                            <!-- <td>{{$submission->id}}</td> -->
                                            <td>{{Str::upper($submission->name)}}</td>
                                            <td>{{$submission->mobile}}</td>
                                            <td>{{$submission->email}}</td>
                                            <td>{{$submission->purpose_visit}}</td>
                                            <td>{{Carbon\Carbon::parse($submission->date)->format('d M Y')}}</td>
                                            <td>{{Carbon\Carbon::parse($submission->time)->format('h:i A')}}</td>
                                            <td>{{Carbon\Carbon::parse($submission->created_at)->format('d M Y h:i A')}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3">Showing {{$submissions->firstItem()}} - {{$submissions->lastItem()}} of {{$submissions->total()}} Results</td>
                                        <td colspan="8"><div class="pull-right">{{ $submissions->withQueryString()->onEachSide(1)->links('vendor.pagination.admin.default') }}</div></td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="11"><p class="h3 txt-danger text-center">No Book A Visit Query Found</p></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{asset('assets/js/datatable/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/datatable/datatables/datatable.custom.js')}}"></script>
@endsection

@section('pagejsready')
    $('#nav-submissions-box #nav-submissions, #nav-submissions-box #nav-book-visit a').addClass('active');
    $('#nav-submissions-box .according-menu i').removeClass('fa-angle-right').addClass('fa-angle-down');
    $('#nav-submissions-box ul.sidebar-submenu').css('display','block');
@endsection

@section('pagejsinner')
@endsection