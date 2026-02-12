@extends('layouts.admin.master')
@section('title', 'HomePage SEO | ')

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
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} HomePage SEO</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">HomePage SEO</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="homepage" class="needs-validation" method="post" action="{{ isset($article->id) ? route('homepage.update',['homepage' => $article->id]) : route('homepage.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title">Enter Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="title" name="title" type="text" placeholder="Enter Title" value="{{isset($article->id) ? $article->title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback title-error"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="meta_title">Meta Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="meta_title" name="meta_title" type="text" placeholder="Meta Title" value="{{isset($article->id) ? $article->meta_title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.meta_title-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback meta_title-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="meta_keywords">Meta Keywords<span class="text-danger">*</span></label>
                                <input class="form-control" id="meta_keywords" name="meta_keywords" type="text" placeholder="Meta Tags" value="{{isset($article->id) ? $article->meta_keywords : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.meta_keywords-error"  autocomplete="nope" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" minlength="1" maxlength="100" required>
                                <div class="invalid-feedback meta_keywords-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="meta_description">Meta Description<span class="text-danger">*</span></label>
                                <input class="form-control" id="meta_description" name="meta_description" type="text" placeholder="Meta Description" value="{{isset($article->id) ? $article->meta_description : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message=" Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.meta_description-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback meta_description-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="focus_phrase">Focus Pharase<span class="text-danger">*</span></label>
                                <input class="form-control" id="focus_phrase" name="focus_phrase" type="text" placeholder="Focus Phrase" value="{{isset($article->id) ? $article->focus_phrase : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.focus_phrase-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback focus_phrase-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phrase_synonyms">Phrase Synonyms<span class="text-danger">*</span></label>
                                <input class="form-control" id="phrase_synonyms" name="phrase_synonyms" type="text" placeholder="Phrase Synonyms" value="{{isset($article->id) ? $article->phrase_synonyms : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.phrase_synonyms-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback phrase_synonyms-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="canonical_url">Canonical Url<span class="text-danger">*</span></label>
                                <input class="form-control" id="canonical_url" name="canonical_url" type="text" placeholder="Canonical Url" value="{{isset($article->id) ? $article->canonical_url : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-type="url" data-parsley-type-message="Please enter a valid URL" data-parsley-length="[1,100]" data-parsley-length-message="Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.canonical_url-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback canonical_url-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="schema">Schema<span class="text-danger">*</span></label>
                                <input class="form-control" id="schema" name="schema" type="text" placeholder="Schema" value="{{isset($article->id) ? $article->schema : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.schema-error"  autocomplete="nope" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" minlength="1" maxlength="100" required>
                                <div class="invalid-feedback schema-error"></div>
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
    $('#nav-homepage').addClass('active');
 

@section('pagejsinner')

   
@endsection