@extends('layouts.admin.master')
@section('title', 'Upcoming Event Main Banner | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/sweetalert2.css')}}">
@endsection
@section('style')@endsection

@section('breadcrumb-title')
<h3>Upcoming Event Main Banner</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item">Upcoming Event Main Banner</li>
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
            <form method="get" action="{{ route('upcomingeventmain.index') }}">
                <div class="row">
                    <div class="col-md-9 col-sm-12">
                        <div class="form-group m-0">
                            <input class="form-control" type="search" placeholder="Search" name="search_article" value="@if(isset(request()->search_article)){{request()->search_article}}@endif" data-original-title="" title=""><i class="fa fa-search"></i>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12 text-end">
                        @if(!$existingEntry) 
                            <a class="btn btn-pill btn-primary btn-air-primary btn-lg btn-arcon" href="{{ route('upcomingeventmain.create') }}" role="button">Create Event Banner</a>
                        @else
                            <a class="btn btn-pill btn-primary btn-air-primary btn-lg btn-arcon" href="#" role="button" style="display:none;" disabled>Create Event Banner</a>
                        @endif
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
                                                   <!--  <th scope="col">Author</th>
                                                    <th scope="col">Resources</th>
                                                    <th scope="col">Tags Mapped</th> -->
                                                    <th scope="col">Status</th>
                                                    <th class="text-start" scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(isset($articles) && count($articles) > 0)
                                                    @foreach($articles as $upcomingeventmain)
                                                  
                                                    <tr>
                                                        <td>{{$upcomingeventmain->title}}</td>
                                                        <td>
                                                            <div class="media mb-2">
                                                                <!-- <label class="col-form-label m-r-10">Unpublished</label> -->
                                                                <div class="media-body text-start icon-state">
                                                                    <label class="switch">
                                                                        <input type="checkbox" value="{{$upcomingeventmain->id}}" data-url="{{route('upcomingeventmain.status',['upcomingeventmain' => $upcomingeventmain->id])}}" data-input="statuscheck" data-name="article" @if($upcomingeventmain->status == 1) checked="" @endif><span class="switch-state bg-{{$upcomingeventmain->status == 1 ? 'success' : 'danger'}}"></span>
                                                                    </label>
                                                                </div>
                                                                <!-- <label class="col-form-label m-r-10">Published</label> -->
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-pill" role="group" aria-label="Basic example">
                                                                <a class="btn btn-primary btn-arcon" href="{{route('upcomingeventmain.edit',['upcomingeventmain' => $upcomingeventmain->id])}}" role="button">Edit</a>
                                                                <button class="btn btn-outline-danger delete-upcomingeventmain" data-action="{{URL::signedRoute('upcomingeventmain.destroy', ['upcomingeventmain' => $upcomingeventmain->id])}}" type="button">Delete</button>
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
                                                        <td colspan="10"><h3 class="h3 txt-danger text-center">No Data Found</h3></td>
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
    $('#nav-upcomingeventmain').addClass('active');
@endsection

@section('pagejsinner')
@endsection