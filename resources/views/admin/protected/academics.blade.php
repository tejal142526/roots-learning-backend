@extends('layouts.admin.master')
@section('title', 'Upcoming Events| ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/sweetalert2.css')}}">
@endsection
@section('style')@endsection

@section('breadcrumb-title')
<h3>Upcoming Events</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item">Upcoming Events</li>
@endsection

@section('content')
<div class="container-fluid product-wrapper">
    <div class="product-grid">
        <div class="feature-products">
            <div class="row">
                <div class="col-md-6 products-total">
                    <span class="d-none-productlist filter-toggle">Filters<span class="ml-2"><i class="toggle-data" data-feather="chevron-down"></i></span></span>
                </div>
            </div>
            <form method="get" action="{{ route('upcomingevent.index') }}">
                <div class="row">
                    <div class="col-md-9 col-sm-12">
                        <div class="form-group m-0">
                            <input class="form-control" type="search" placeholder="Search Events" name="search_article" value="@if(isset(request()->search_article)){{request()->search_article}}@endif" data-original-title="" title=""><i class="fa fa-search"></i>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12 text-end">
                        <a class="btn btn-pill btn-primary btn-air-primary btn-lg btn-arcon" href="{{ route('upcomingevent.create') }}" role="button">Create Events</a>
                    </div>
                </div>
            </form>
        </div>
        <div class="product-wrapper-grid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="best-seller-table responsive-tbl">
                                <div class="item">
                                    <div class="table-responsive product-list">
                                        <table class="table table-bordernone">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Start Date</th>
                                                    <th scope="col">End Date</th>
                                                    <!-- <th scope="col">Tags Mapped</th> -->
                                                    <th scope="col">Status</th>
                                                    <th class="text-start" scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(isset($articles) && count($articles) > 0)
                                                    @foreach($articles as $academic)
                                                    <tr>
                                                        <td>{{$academic->title}}</td>
                                                        <td>{{$academic->start_date != '' ? Carbon\Carbon::parse($academic->start_date)->format('d M Y') : 'NA'}}</td>
                                                        <td>{{$academic->end_date != '' ? Carbon\Carbon::parse($academic->end_date)->format('d M Y') : 'NA'}}</td>
                                                        <!-- <td>{{$academic->tags_count}}</td> -->
                                                        <td>
                                                            <div class="media mb-2">
                                                                <!-- <label class="col-form-label m-r-10">Unpublished</label> -->
                                                                <div class="media-body text-start icon-state">
                                                                    <label class="switch">
                                                                        <input type="checkbox" value="{{$academic->id}}" data-url="{{route('upcomingevent.status',['academic' => $academic->id])}}" data-input="statuscheck" data-name="article" @if($academic->status == 1) checked="" @endif><span class="switch-state bg-{{$academic->status == 1 ? 'success' : 'danger'}}"></span>
                                                                    </label>
                                                                </div>
                                                                <!-- <label class="col-form-label m-r-10">Published</label> -->
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-pill" role="group" aria-label="Basic example">
                                                                <a class="btn btn-primary btn-arcon" href="{{route('upcomingevent.edit',['upcomingevent' => $academic->id])}}" role="button">Edit</a>
                                                                <button class="btn btn-outline-danger delete-article" data-action="{{URL::signedRoute('upcomingevent.destroy', ['upcomingevent' => $academic->id])}}" type="button">Delete</button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    <tr>
                                                        <td colspan="3">Showing {{$articles->firstItem()}} - {{$articles->lastItem()}} of {{$articles->total()}} Results</td>
                                                        <td colspan="4"><div class="pull-right">{{ $articles->withQueryString()->onEachSide(1)->links('vendor.pagination.admin.default') }}</div></td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="10"><h3 class="h3 txt-danger text-center">No Events Found</h3></td>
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
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{asset('assets/js/sweet-alert/sweetalert.min.js')}}"></script>
@endsection

@section('pagejsready')
    $('#nav-academics').addClass('active');
@endsection

@section('pagejsinner')
@endsection