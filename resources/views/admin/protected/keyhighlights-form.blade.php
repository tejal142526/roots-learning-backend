@extends('layouts.admin.master')
@section('title', 'Key Highlights | ')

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
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} Blogs</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">Blogs</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="article_form" class="needs-validation" method="post" action="{{ isset($article->id) ? route('blogs.update',['blog' => $article->id]) : route('blogs.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitle">Blog Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="articletitle" name="articletitle" type="text" placeholder="Blog Title" value="{{isset($article->id) ? $article->title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="10" maxlength="100" autocomplete="nope" onkeyup="functions.to_slug('articletitle')" required>
                                <div class="invalid-feedback articletitle-error"></div>
                            </div>
                            <!-- <div class="col-md-6 mb-3">
                                <label for="author">Author<span class="text-danger">*</span></label>
                                <input class="form-control" id="author" name="author" type="text" placeholder="Author" value="{{isset($article->id) ? Str::of($article->author)->title() : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[3, 100]" data-parsley-length-message="Minimum 3 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.author-error" minlength="3" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback author-error"></div>
                            </div> -->
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitleslug">Blog Slug<span class="text-danger">*</span></label>
                                <input class="form-control" id="articletitleslug" name="articletitleslug" type="text" placeholder="Blog Slug" value="{{isset($article->id) ? $article->slug : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitleslug-error" minlength="10" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback articletitleslug-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="metatitle">Meta Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="metatitle" name="metatitle" type="text" placeholder="Meta Title" value="{{isset($article->id) ? $article->meta_title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.metatitle-error" minlength="10" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback metatitle-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="metatags">Meta Tags<span class="text-danger">*</span></label>
                                <input class="form-control man_flt" id="metatags" name="metatags" type="text" placeholder="Meta Tags" value="{{isset($article->id) ? $article->meta_tags : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[5, 100]" data-parsley-length-message="Minimum 5 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.metatags-error" minlength="5" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback metatags-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="metadescription">Meta Description<span class="text-danger">*</span></label>
                                <input class="form-control" id="metadescription" name="metadescription" type="text" placeholder="Meta Description" value="{{isset($article->id) ? $article->meta_description : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[5, 100]" data-parsley-length-message="Minimum 5 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.metadescription-error" minlength="5" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback metadescription-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="videourl">Video URL link<span></span></label>
                                <input class="form-control" id="videourl" name="videourl" type="text" placeholder="Video Url" value="{{isset($article->id) ? $article->video_url : ''}}"  data-parsley-trigger="keyup change" data-parsley-length-message="Only URL is allowed" data-parsley-errors-container=".invalid-feedback.videourl-error">
                                <div class="invalid-feedback videourl-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description">Description<span class="text-danger">*</span></label>
                                <textarea name="description" id="description" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? (count($article->article_contents) > 0) ? $article->article_contents->first()->description : '' : ''}}</textarea>
                                <div class="invalid-feedback description-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone">Blog Image<span></span></label>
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
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone-video">Blog Video Thumbnail<span></span></label>
                                <div class="dropzone dropzone-primary" id="media-dropzone-video">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop videos Thumbnail here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response"></div>
                                <div class="invalid-feedback video-error"></div>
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
    $('#nav-keyhighlights').addClass('active');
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
    var descriptionEditor;
    ClassicEditor.create(document.querySelector('#description'), editor_config).then( editor => {descriptionEditor = editor;}).catch( error => {console.error( error );});
    
    try {
        var uploadedDocumentMap = {}
        Dropzone.autoDiscover = false;
        const mediadropzone = new Dropzone('#media-dropzone', {
            url: '{{ route('media.store') }}',
            params: {'mt':'key-highlights', 'nm':'key-highlights', 'tp':'image'},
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
                    error_message = message;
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
                    this.options.thumbnail.call(this, file, "{{asset('storage/app/public/assets/images/key-highlights/'.$article->image)}}");
                    file.previewElement.classList.add('dz-success');
                    file.previewElement.classList.add('dz-complete');
                    file.previewElement.width = '120px';
                    $(".dz-hidden-input").prop("disabled",true);
                @endif
            }
        })

        // videos
        const videoThumbnailDropzone = new Dropzone('#media-dropzone-video', {
            url: '{{ route('media.store') }}',
            params: {'mt':'key-highlights', 'nm':'key-highlights', 'tp':'video_thumbnail'},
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
                if (typeof response.media_id !== 'undefined') {
                    $(file.previewElement).addClass('dz-success dz-complete');
                    $('.dropzone-response').append('<input type="hidden" name="video_thumbnail[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">');
                    uploadedDocumentMap[file.name] = response.original_name;
                    videoThumbnailDropzone.removeEventListeners();
                }
            },
            error: function (file, message) {
                let error_message = 'Invalid File';
                if (typeof message.errors !== 'undefined') {
                    error_message = message.errors.file[0];
                } else {
                    error_message = message;
                }
                videoThumbnailDropzone.removeFile(file);
                functions.notification('failed', error_message);
            },
            removedfile: function (file) {
                file.previewElement.remove();
                let name = typeof file.name !== 'undefined' ? file.name : uploadedDocumentMap[file.name];
                $('.dropzone-response').find('input[name="video_thumbnail[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled", false);
                videoThumbnailDropzone.setupEventListeners();
            },
            init: function () {
                // If you want to preload existing video thumbnail
                @if(isset($article->video_thumbnail))
                    $('.dropzone-response').append('<input type="hidden" name="video_thumbnail[]" data-media-name="{{$article->video_thumbnail}}" value="{{$article->video_thumbnail}}">');
                    let file = { name: "{{$article->video_thumbnail}}", size: {{$article->video_thumbnail_size}} }; // Ensure you have video_thumbnail_size in your article
                    this.options.addedfile.call(this, file);
                    this.options.thumbnail.call(this, file, "{{ asset('storage/app/public/assets/thumbnails/'.$article->video_thumbnail) }}");
                    file.previewElement.classList.add('dz-success');
                    file.previewElement.classList.add('dz-complete');
                    file.previewElement.width = '120px';
                    $(".dz-hidden-input").prop("disabled", true);
                @endif
            }
        });

    } catch (error) {
		console.log(error);
	}

    
@endsection