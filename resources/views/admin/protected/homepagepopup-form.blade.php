@extends('layouts.admin.master')
@section('title', 'Home Page PopUp | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/dropzone.css')}}">
@endsection

@section('style')
<style>
    .invalid-feedback {
        display: block;
        color: #f34770 !important;
    }
    .parsley-errors-list {
        font-size: 80%;
        color: #f34770;
        list-style-type: none;
        padding-inline-start: 0px;
    }

    .invalid-feedback .parsley-errors-list {
        font-size: inherit;
    }
</style>
@endsection

@section('breadcrumb-title')
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} Home Page PopUp</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('homepagepopup.index') }}">Home Page PopUp</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="homepagepopup-form" class="needs-validation" method="post" action="{{ isset($article->id) ? route('homepagepopup.update',['homepagepopup' => $article->id]) : route('homepagepopup.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="url">Enter URL<span class="text-danger">*</span></label>
                                <input class="form-control" 
                                id="url" 
                                name="url" 
                                type="url" 
                                placeholder="Enter a valid URL" 
                                value="{{isset($article->id) ? $article->url : ''}}" 
                                data-parsley-required="true" 
                                data-parsley-trigger="keyup change" 
                                data-parsley-type="url" 
                                data-parsley-type-message="Please enter a valid URL" 
                                data-parsley-length="[1, 100]" 
                                data-parsley-length-message="Maximum 100 characters are allowed" 
                                data-parsley-required-message="This field is required" 
                                data-parsley-errors-container=".invalid-feedback.url-error" 
                                minlength="1" 
                                maxlength="100" 
                                autocomplete="off" 
                                required>
                                <div class="invalid-feedback url-error"></div>
                            </div>
                        </div>
                        </div>
                        <button class="btn btn-primary btn-arcon" type="submit">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script src="{{asset('assets/js/parsley/parsley.min.js')}}"></script>
    <script src="{{asset('assets/js/select2/select2.full.min.js')}}"></script>
    <script src="{{asset('assets/js/editor/ckeditor/custom/ckeditor.120722.js')}}"></script>
    <script src="{{asset('assets/js/dropzone/dropzone.js')}}"></script>
@endsection

@section('pagejsready')
    $('#nav-homepagepopup').addClass('active');

@endsection

@section('pagejsinner')
 
@endsection