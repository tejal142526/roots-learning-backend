@extends('layouts.admin.master')
@section('title', 'Upcoming Events | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/dropzone.css')}}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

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

    #media-dropzone-attachment .dz-remove{
        position: absolute;
        width: 100%;
        bottom: -25px;
        left: 53%;
        transform: translateX(-50%);
    }
</style>
@endsection

@section('breadcrumb-title')
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} Upcoming Events</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('upcomingevent.index') }}">Upcoming Events</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="article_form" class="needs-validation" method="post" action="{{ isset($article->id) ? route('upcomingevent.update',['upcomingevent' => $article->id]) : route('upcomingevent.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="articletitle">Event Title<span class="text-danger">*</span></label>
                                    <input class="form-control" id="articletitle" name="articletitle" type="text" placeholder="Events Title" value="{{isset($article->id) ? $article->title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message= "Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="1" maxlength="100" autocomplete="nope" onkeyup="functions.to_slug('articletitle')" required>
                                    <div class="invalid-feedback articletitle-error"></div>
                                </div>
                              
                            </div>
                    
                          <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_time">Start Time<span class="text-danger">*</span></label>
                                    <input class="form-control" id="start_time" name="start_time" type="time" placeholder="Start Time" value="{{isset($article->id) ? $article->start_time : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change"  data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.start_time-error" autocomplete="nope" required>
                                    <div class="invalid-feedback start_time-error"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="end_time">End Time<span class="text-danger">*</span></label>
                                    <input class="form-control" id="end_time" name="end_time" type="time" placeholder="End Time" value="{{isset($article->id) ? $article->end_time : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change"  data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.end_time-error"  autocomplete="nope" required>
                                    <div class="invalid-feedback end_time-error"></div>
                                </div>
                        </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="startdate">Start Date<span class="text-danger">*</span></label>
                                    <input class="form-control" id="startdate" name="startdate" type="date" placeholder="Start Date" value="{{isset($article->id) ? Carbon\Carbon::parse($article->start_date)->format('Y-m-d') : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.startdate-error" autocomplete="nope" required>
                                    <div class="invalid-feedback startdate-error"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="enddate">End Date<span class="text-danger">*</span></label>
                                    <input class="form-control man_flt" id="enddate" name="enddate" type="date" placeholder="End Date" value="{{isset($article->id) ? Carbon\Carbon::parse($article->end_date)->format('Y-m-d') : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.enddate-error" autocomplete="nope" required>
                                    <div class="invalid-feedback enddate-error"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="event_description"> Description<span class="text-danger">*</span></label>
                                    <input class="form-control" id="event_description" name="event_description" type="text" placeholder=" Description" value="{{ isset($article->id) && count($article->article_contents) > 0 ? $article->article_contents->first()->description : '' }}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[5, 50]" data-parsley-length-message="Minimum 5 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.event_description-error" minlength="5" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback event_description-error"></div>
                                </div>
                            </div>
                            
                            <div class="row" id="event-sections">
                                @if(isset($article) && $article->articleAboutUsMappings)
                                    @foreach($article->articleAboutUsMappings as $index => $aboutEvent)
                                        <div class="col-md-12 mb-3 event-section">
                                            <label for="about_event_{{ $index }}">About the Event<span class="text-danger">*</span></label>
                                            <textarea name="about_event[]" id="about_event_{{ $index }}" 
                                                data-parsley-required="false" 
                                                data-parsley-trigger="keyup change" 
                                                autocomplete="nope" 
                                                data-parsley-errors-container=".invalid-feedback.about_event-error">
                                                {{ $aboutEvent->about_event }}
                                            </textarea>
                                            <div class="invalid-feedback about_event-error"></div>
                                            <button type="button" class="btn btn-danger remove-section-btn">Remove</button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-md-12 mb-3 event-section">
                                        <label for="about_event_0">About the Event<span class="text-danger">*</span></label>
                                        <textarea name="about_event[]" id="about_event_0" 
                                            data-parsley-required="false" 
                                            data-parsley-trigger="keyup change" 
                                            autocomplete="nope" 
                                            data-parsley-errors-container=".invalid-feedback.about_event-error">
                                        </textarea>
                                        <div class="invalid-feedback about_event-error"></div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <button type="button" id="add-section-btn" class="btn btn-primary mt-3">
                                    <i class="fas fa-plus"></i> Add Section
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="meta_title">Meta Title<span class="text-danger">*</span></label>
                                    <input class="form-control" id="meta_title" name="meta_title" type="text" placeholder="Meta Title" value="{{isset($article->id) ? $article->meta_title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.meta_title-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback meta_title-error"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="meta_tags">Meta Keywords<span class="text-danger">*</span></label>
                                    <input class="form-control" id="meta_tags" name="meta_tags" type="text" placeholder="Meta Tags" value="{{isset($article->id) ? $article->meta_tags : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.meta_tags-error"  autocomplete="nope" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" minlength="1" maxlength="100" required>
                                    <div class="invalid-feedback meta_tags-error"></div>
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
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone">Event Image<span class="text-danger">*</span></label>
                                <div class="dropzone dropzone-primary" id="media-dropzone">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response"></div>
                                <div class="invalid-feedback images-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="seo_image_name">Enter Image Name<span class="text-danger">*</span></label>
                                <input class="form-control" id="seo_image_name" name="seo_image_name" type="text" placeholder="Enter Image Name" value="{{isset($article->id) ? $article->seo_image_name : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change"  data-parsley-type-message="This field is required" data-parsley-length="[1,100]" data-parsley-length-message="Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.seo_image_name-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback seo_image_name-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="seo_alt_text">Alt Text<span class="text-danger">*</span></label>
                                <input class="form-control" id="seo_alt_text" name="seo_alt_text" type="text" placeholder="Seo Alt Text" value="{{isset($article->id) ? $article->seo_alt_text : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.seo_alt_text-error"  autocomplete="nope" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" minlength="1" maxlength="100" required>
                                <div class="invalid-feedback seo_alt_text-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="seo_image_title">Enter Image Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="seo_image_title" name="seo_image_title" type="text" placeholder="Enter Image Title" value="{{isset($article->id) ? $article->seo_image_title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change"  data-parsley-type-message="This field is required" data-parsley-length="[1,100]" data-parsley-length-message="Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.seo_image_title-error" minlength="1" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback seo_image_title-error"></div>
                            </div>
                            {{-- <div class="col-md-6 mb-3">
                                <label for="schema">Schema<span class="text-danger">*</span></label>
                                <input class="form-control" id="schema" name="schema" type="text" placeholder="Schema" value="{{isset($article->id) ? $article->schema : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.schema-error"  autocomplete="nope" data-parsley-length="[1,100]" data-parsley-length-message=" Maximum 100 character is allowed" minlength="1" maxlength="100" required>
                                <div class="invalid-feedback schema-error"></div>
                            </div> --}}
                        </div>
                        {{-- <div class="row"> --}}
                            {{-- <div class="col-md-12 mb-3">
                                <label for="media-dropzone-attachment">PDF Attachments</label>
                                <div class="dropzone dropzone-primary" id="media-dropzone-attachment">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>pdf</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response-attachment"></div>
                                <div class="invalid-feedback attachment-error"></div>
                            </div>
                        </div> --}}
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
    $('#nav-academics').addClass('active');
    $(".select2").select2();
    $("select#tags").select2( {
        dropdownParent: $('#tagsbox'),
        dropdownAutoWidth: !0,
        width:"90%",
        tags:true,
        createTag: function (tag) {
            // Check if the option is already there
            var found = false;
            $("#tags option").each(function() {
                if ($.trim(tag.term).toLowerCase() === $.trim($(this).text()).toLowerCase()) {
                    found = true;
                }
            });

            // Show the suggestion only if a match was not found
            if (!found) {
                return {
                    id: tag.term,
                    text: tag.term,
                    isNew: true
                };
            }
        }
    });
@endsection

@section('pagejsinner')
    var editor_config = {
        toolbar: {
            items: ['heading', '|', 'bold', 'italic', '|', 'bulletedList', 'numberedList', '|', 'link', '|', 'insertTable', '|', 'undo', 'redo', '|', 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'indentBlock']
        },
        table: {
            contentToolbar: [ 'tableColumn', 'tableRow', 'mergeTableCells' ]
        },
        link: {
            decorators: {
                addTargetToExternalLinks: {
                    mode: 'automatic',
                    callback: url => /^(https?:)?\/\//.test( url )
                }
            }
        },
        language: 'en'
    };

    {{-- var descriptionEditor;
    ClassicEditor.create(document.querySelector('#description'), editor_config).then( editor => {descriptionEditor = editor;}).catch( error => {console.error( error );}); --}}
    
    var about_eventEditor;
    ClassicEditor.create(document.querySelector('#about_event'), editor_config).then( editor => {about_eventEditor = editor;}).catch( error => {console.error( error );});
    
    {{-- var facilitator_descriptionEditor;
    ClassicEditor.create(document.querySelector('#facilitator_description'), editor_config).then( editor => {facilitator_descriptionEditor = editor;}).catch( error => {console.error( error );}); --}}


    try {
        var uploadedDocumentMap = {}
        var uploadedDocumentMapAttachment = {}
        Dropzone.autoDiscover = false;

        // Images
        const mediadropzone = new Dropzone('#media-dropzone', {
            url: '{{ route('media.store') }}',
            params: {'mt':'UpcomingEvents', 'nm':'UpcomingEvents', 'tp':'image'},
            maxFilesize: 1, // MB
            uploadMultiple: false,
            maxFiles: 1,
            addRemoveLinks: true,
            clickable: true,
            acceptedFiles: ".jpeg,.jpg,.png",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (file, response) {
                if(typeof response.media_id != 'undefined') {
                    $(file.previewElement).addClass('dz-success dz-complete');
                    $('.dropzone-response').append('<input type="hidden" name="images[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">')
                    uploadedDocumentMap[file.name] = response.original_name;
                    mediadropzone.removeEventListeners();
                }
            },
            error: function(file, message) {
                var error_message = 'Invalid File';
                if(typeof message.errors != 'undefined') {
                    error_message = message.errors.file[0];
                } else {
                    error_message = message.message;
                }
                // mediadropzone.removeAllFiles(true);
                mediadropzone.removeFile(file);
                functions.notification('failed',error_message);
            },
            removedfile: function (file) {
                file.previewElement.remove()
                var name = ''
                if (typeof file.name !== 'undefined') {
                    name = file.name
                } else {
                    name = uploadedDocumentMap[file.name]
                }
                $('.dropzone-response').find('input[name="images[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled",false);
                mediadropzone.setupEventListeners();
            },
            init: function () {
                @if(isset($article->id))
                    $('.dropzone-response').append('<input type="hidden" name="images[]" data-media-name="{{$article->image}}" value="{{$article->image}}">')
                    var file = { name: "{{$article->image}}", size: {{$article->image_size}} };
                    this.options.addedfile.call(this, file)
                    {{-- this.options.thumbnail.call(this, file, "{{asset('storage/app/public/assets/images/UpcomingEvents/'.$article->image)}}"); --}}
                    this.options.thumbnail.call(this, file, "{{ Storage::disk('s3')->url('assets/images/UpcomingEvents/'.$article->image) }}");
                    file.previewElement.classList.add('dz-success');
                    file.previewElement.classList.add('dz-complete');
                    file.previewElement.width = '120px';
                    $(".dz-hidden-input").prop("disabled",true);
                @endif
            }
        })

        // Attachments
        const mediadropzoneattachment = new Dropzone('#media-dropzone-attachment', {
            url: '{{ route('media.store') }}',
            params: {'mt':'academics', 'nm':'Academics', 'tp':'attachment'},
            maxFilesize: 5, // MB
            // uploadMultiple: true,
            maxFiles: 5,
            addRemoveLinks: true,
            clickable: true,
            acceptedFiles: ".pdf",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (file, response) {
                if(typeof response.media_id != 'undefined') {
                    $(file.previewElement).addClass('dz-success dz-complete');
                    $('.dropzone-response-attachment').append('<input type="hidden" name="attachments[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">')
                    uploadedDocumentMapAttachment[file.name] = response.original_name;
                    mediadropzoneattachment.removeEventListeners();
                }
            },
            error: function(file, message) {
                console.log("message", message);
                var error_message = 'Invalid File';
                if(typeof message.errors != 'undefined') {
                    error_message = message.errors.file[0];
                } else if(typeof message.message != 'undefined') {
                    error_message = message.message;
                } else {
                    error_message = message;
                }
                // mediadropzoneattachment.removeAllFiles(true);
                mediadropzoneattachment.removeFile(file);
                functions.notification('failed',error_message);
            },
            removedfile: function (file) {
                file.previewElement.remove()
                var name = ''
                if (typeof file.name !== 'undefined') {
                    name = file.name
                } else {
                    name = uploadedDocumentMapAttachment[file.name]
                }
                $('.dropzone-response-attachment').find('input[name="attachments[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled",false);
                mediadropzoneattachment.setupEventListeners();
            },
            init: function () {
                @if(isset($article->id))
                    @foreach(collect($article->article_contents)->whereIn('type', [4]) as $key => $content)
                        $('.dropzone-response-attachment').append('<input type="hidden" name="attachments[]" data-media-name="{{$content->title}}" value="{{$content->description}}">')
                        var file{{$key}} = { name: "{{$content->title}}", size: {{$content->media_size}} };
                        this.options.addedfile.call(this, file{{$key}})
                        this.options.thumbnail.call(this, file{{$key}}, "{{asset('assets/images/icons/pdf.png')}}");
                        file{{$key}}.previewElement.classList.add('dz-success');
                        file{{$key}}.previewElement.classList.add('dz-complete');
                        file{{$key}}.previewElement.width = '120px';
                        $(".dz-hidden-input").prop("disabled",true);
                    @endforeach
                @endif
            }
        })
    } catch (error) {
		console.log(error);
	}


document.addEventListener('DOMContentLoaded', function () {
    const maxSections = 2;
    const eventSectionsContainer = document.getElementById('event-sections');
    const addSectionBtn = document.getElementById('add-section-btn');
    let editorCount = document.querySelectorAll('textarea[name="about_event[]"]').length;

    // Initialize CKEditor for existing textareas
    document.querySelectorAll('textarea[name="about_event[]"]').forEach((textarea, index) => {
        ClassicEditor.create(textarea)
            .then(editor => {
                window[`editor_instance_${index}`] = editor;

                // Sync CKEditor content with textarea value
                editor.model.document.on('change:data', () => {
                    textarea.value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });
    });

    // Add new section logic
    addSectionBtn.addEventListener('click', function () {
        const currentSections = eventSectionsContainer.getElementsByClassName('event-section').length;

        if (currentSections < maxSections) {
            editorCount++;

            const newSection = document.createElement('div');
            newSection.className = 'event-section row mt-3';
            newSection.innerHTML = `
                <div class="col-md-12 mb-3">
                    <label for="about_event_${editorCount}">About the Event<span class="text-danger">*</span></label>
                    <textarea name="about_event[]" id="about_event_${editorCount}" 
                        data-parsley-required="true" 
                        data-parsley-trigger="keyup change" 
                        autocomplete="nope" 
                        data-parsley-errors-container=".invalid-feedback.about_event-error"></textarea>
                    <div class="invalid-feedback about_event-error"></div>
                    <button type="button" class="btn btn-danger remove-section-btn">Remove</button>
                </div>
            `;

            eventSectionsContainer.appendChild(newSection);

            // Initialize CKEditor for the newly added textarea
            const newTextarea = document.querySelector(`#about_event_${editorCount}`);
            ClassicEditor.create(newTextarea)
                .then(editor => {
                    window[`editor_instance_${editorCount}`] = editor;

                    // Sync CKEditor content with textarea value
                    editor.model.document.on('change:data', () => {
                        newTextarea.value = editor.getData();
                    });
                })
                .catch(error => {
                    console.error(error);
                });

            // Reinitialize Parsley for dynamic fields
            $('#article-form').parsley().refresh();

            // Hide the Add Section button if max sections reached
            if (currentSections + 1 >= maxSections) {
                addSectionBtn.style.display = 'none';
            }
        } else {
            alert('You can only add up to ' + maxSections + ' sections.');
        }
    });

    // Remove section logic
    eventSectionsContainer.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-section-btn')) {
            const section = event.target.closest('.event-section');
            section.remove();

            const currentSections = eventSectionsContainer.getElementsByClassName('event-section').length;

            // Show the Add Section button if sections are below max
            if (currentSections < maxSections) {
                addSectionBtn.style.display = 'block';
            }

            // Reinitialize Parsley for dynamic fields
            $('#article-form').parsley().refresh();
        }
    });
});




@endsection