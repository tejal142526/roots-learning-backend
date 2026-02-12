@extends('layouts.admin.master')
@section('title', 'Dashboard')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/daterange-picker.css')}}">
@endsection

@section('style')@endsection

@section('breadcrumb-title')@endsection

@section('breadcrumb-items')@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6 col-xl-4 col-lg-6">
            <a class="card o-hidden" href="{{ route('upcomingevent.index') }}">
                <div class="bg-secondary b-r-4 card-body">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="database"></i></div>
                        <div class="media-body"><span class="m-0">Upcoming Events</span>
                            <h4 class="mb-0 counter">{{$articles}}</h4><i class="icon-bg" data-feather="database"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4 col-lg-6">
            <a class="card o-hidden" href="{{ route('contactenquiry.index') }}">
                <div class="bg-secondary b-r-4 card-body">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="database"></i></div>
                        <div class="media-body"><span class="m-0">Contact Enquiry</span>
                            <h4 class="mb-0 counter">{{$contact_us}}</h4><i class="icon-bg" data-feather="database"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
         <div class="col-sm-6 col-xl-4 col-lg-6">
            <a class="card o-hidden" href="{{ route('nominateduser') }}">
                <div class="bg-secondary b-r-4 card-body">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="shopping-bag"></i></div>
                        <div class="media-body"><span class="m-0">Nominate User for Events</span>
                            <h4 class="mb-0 counter">{{$nominate_user}}</h4><i class="icon-bg" data-feather="shopping-bag"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
         <div class="col-sm-6 col-xl-4 col-lg-6">
            <a class="card o-hidden" href="{{ route('eventregister') }}">
                <div class="bg-secondary b-r-4 card-body">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="shopping-bag"></i></div>
                        <div class="media-body"><span class="m-0">Register User for Events</span>
                            <h4 class="mb-0 counter">{{$register_user}}</h4><i class="icon-bg" data-feather="shopping-bag"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
       
    </div>
</div>
@endsection

@section('script')@endsection

@section('pagejsready')
    $('#nav-dashboard').addClass('active');
@endsection

@section('pagejsinner')@endsection
