@extends('layouts.admin.master')
@section('title', 'Newsletter | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/datatables.css')}}">
@endsection

@section('style')@endsection

@section('breadcrumb-title')
<h3>Newsletter</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item">Submissions</li>
<li class="breadcrumb-item">Newsletter</li>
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
                                    <th>Email</th>
                                    <th>Query At</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($submissions) && count($submissions) > 0)
                                    @foreach ($submissions as $submission)
                                        <tr>
                                            <td>{{$submission->email}}</td>
                                            <td>{{Carbon\Carbon::parse($submission->created_at)->format('d M Y h:i A')}}</td>
                                            <td></td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3">Showing {{$submissions->firstItem()}} - {{$submissions->lastItem()}} of {{$submissions->total()}} Results</td>
                                        <td colspan="8"><div class="pull-right">{{ $submissions->withQueryString()->onEachSide(1)->links('vendor.pagination.admin.default') }}</div></td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="11"><p class="h3 txt-danger text-center">No Newsletter Query Found</p></td>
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
    $('#nav-submissions-box #nav-submissions, #nav-submissions-box #nav-newsletter a').addClass('active');
    $('#nav-submissions-box .according-menu i').removeClass('fa-angle-right').addClass('fa-angle-down');
    $('#nav-submissions-box ul.sidebar-submenu').css('display','block');
@endsection

@section('pagejsinner')
@endsection