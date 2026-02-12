@extends('layouts.admin.master')
@section('title', 'Skills assetment | ')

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
<h3>{{ isset($skillsMaster->id) ? 'Edit' : 'Create' }} Skills Assessment Form</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('skillsassetment.index') }}">Skills Assessment Form</a></li>
<li class="breadcrumb-item">{{ isset($skillsMaster->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="skills_form" class="needs-validation" method="post" action="{{ isset($skillsMaster->id) ? route('skillsassetment.update',['skillsassetment' => $skillsMaster->id]) : route('skillsassetment.store') }}" data-parsley-validate novalidate>
                @csrf
 
                @if(isset($skillsMaster->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <input type="hidden" name="skills_id" value="{{ $skillsMaster->id ?? '' }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="skills_name">Skills assetment Form Name<span class="text-danger">*</span></label>
                                <input class="form-control" id="skills_name" name="skills_name" type="text" placeholder="Form Name" value="{{isset($skillsMaster->id) ? $skillsMaster->name : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.skills_name-error" minlength="10" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback articletitle-error"></div>
                            </div>
                          
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="skill_questions">Write a Question<span class="text-danger">*</span></label>
                                <div class="slug-container">
                                    @if(isset($skillsMaster->skills_questions) && $skillsMaster->skills_questions->count() > 0)
                                    @foreach($skillsMaster->skills_questions as $index => $question)
                                        <div class="d-flex align-items-center slug-item mt-2">
                                            <div class="w-100">
                                              
                                                <input type="hidden" name="skill_questions[{{ $index }}][skills_id]" value="{{ $skillsMaster->id }}">
                                                <!-- Hidden field for question ID -->
                                                <input type="hidden" name="skill_questions[{{ $index }}][id]" value="{{ $question->id }}">
                                                <!-- Question input -->
                                                <input class="form-control" name="skill_questions[{{ $index }}][question]" type="text" placeholder="Questions for Form" value="{{ $question->questions }}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.skill_questions-error" minlength="10" maxlength="100" autocomplete="nope" required >
                                                
                                            </div>
                                            <button type="button" class="btn btn-danger px-3 ms-3 remove-slug">-</button>
                                        </div>
                                    @endforeach
                                 @endif
                            
                              
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="w-100">
                                            <input type="hidden" name="skill_questions[new][skills_id]" value="{{ $skillsMaster->id ?? '' }}">
                                            <input class="form-control" name="skill_questions[new][question]" type="text" placeholder="Questions for Form" minlength="10" maxlength="100" autocomplete="nope" >
                                        </div>
                                        <button type="button" class="btn btn-primary px-3 ms-3 add-question">+</button>
                                    </div>
                                </div>

                                <div class="invalid-feedback articletitleslug-error"></div>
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
  
$(document).ready(function () {
    const skillId = '{{ $skillsMaster->id ?? '' }}';  
    const maxQuestions = 40;

    $(document).on('click', '.add-question', function () {
            const index = $('.slug-container .slug-item').length; 

            if (index >= maxQuestions) {
                toastr.error("You can only add up to 40 questions.");
                return; 
            }
            let newSlug = `
            <div class="d-flex align-items-center slug-item mt-2">
                <div class="w-100">
                    <input type="hidden" name="skill_questions[new][skills_id]" value="${skillId}">
                    <input type="hidden" name="skill_questions[new][id]" value="">
                    <input class="form-control" name="skill_questions[new][question]" type="text" placeholder="Questions for Form" minlength="1" maxlength="100" autocomplete="nope">
                </div>
                <button type="button" class="btn btn-danger px-3 ms-3 remove-slug">-</button>
            </div>`;

            $('.slug-container').append(newSlug); 
        
    });

    // Remove input fields dynamically
    $(document).on('click', '.remove-slug', function () {
        $(this).closest('.slug-item').remove();
    });
});



@endsection