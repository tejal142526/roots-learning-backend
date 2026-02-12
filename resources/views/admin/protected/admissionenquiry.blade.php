@extends('layouts.admin.master')
@section('title', 'Admission Enquiry | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/datatables.css')}}">
@endsection

@section('style')@endsection

@section('breadcrumb-title')
<h3>Contact Enquiry</h3>
@endsection

@section('breadcrumb-items')
<button type="button" class="btn btn-info btn-lg" style="margin-right: 5px; padding-left: 10px; padding-right: 10px; background-color: #f05f25;" data-bs-toggle="modal" data-bs-target="#myModal">Export</button>
<!-- <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li> -->
<!-- <li class="breadcrumb-item">Admission Enquiry</li> -->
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
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Organization</th>
                                    <th>Query</th>
                                
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($admissionenquiries) && count($admissionenquiries) > 0)
                                    @foreach ($admissionenquiries as $admissionenquiry)
                                 
                                        <tr>
                                            <td>{{Str::upper($admissionenquiry->name. ' ' . $admissionenquiry->last_name)}}</td>
                                            <td>{{$admissionenquiry->email}}</td>
                                            <td>{{$admissionenquiry->mobile}}</td>
                                            <td>{{$admissionenquiry->organization}}</td>
                                            <td>{{$admissionenquiry->any_query}} </td>
                                            <td>{{Carbon\Carbon::parse($admissionenquiry->created_at)->format('d M Y h:i A')}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3">Showing {{$admissionenquiries->firstItem()}} - {{$admissionenquiries->lastItem()}} of {{$admissionenquiries->total()}} Results</td>
                                        <td colspan="8"><div class="pull-right">{{ $admissionenquiries->withQueryString()->onEachSide(1)->links('vendor.pagination.admin.default') }}</div></td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="11"><p class="h3 txt-danger text-center">No Enquiry Found</p></td>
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

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Range:</h5>
            </div>
            <div class="modal-body">
                <form action="" id="download-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date1">From:</label>
                                <input type="date" id="date1" name="date1" class="form-control" required max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date2">To:</label>
                                <input type="date" id="date2" name="date2" class="form-control" required max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="download-button" class="btn btn-info btn-sm">Download</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{asset('assets/js/datatable/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/datatable/datatables/datatable.custom.js')}}"></script>
<script>
    $('#download-button').on('click', function() {
    var date1 = $('#date1').val();
    var date2 = $('#date2').val();

    if (!date1 || !date2) {
        alert('Please select both dates.');
        return; 
    }

    $.ajax({
    url: '{{ url("admissionenquiry/download") }}',
    type: 'POST',
    data: {
        date1: date1,
        date2: date2,
        _token: '{{ csrf_token() }}'
    },
    xhrFields: {
        responseType: 'blob' // Set the expected response type to Blob
    },
    success: function(response, status, xhr) {
        var contentType = xhr.getResponseHeader('Content-Type');
        var disposition = xhr.getResponseHeader('Content-Disposition');

        if (contentType && disposition && contentType.includes('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')) {
            var blob = new Blob([response], { type: contentType });

            var now = new Date();
            var currentDate = now.getFullYear() + '-' + (now.getMonth() + 1).toString().padStart(2, '0') + '-' + now.getDate().toString().padStart(2, '0');
            var currentTime = now.getHours().toString().padStart(2, '0') + '-' + now.getMinutes().toString().padStart(2, '0') + '-' + now.getSeconds().toString().padStart(2, '0');
            
            // Create a filename with the current date and time
            var filename = 'ContactEnquiry-' + 'Date:' + currentDate + '-Time:' + currentTime + '.xlsx';

            // Create a temporary URL for the Blob object
            var url = window.URL.createObjectURL(blob);

            // Create a temporary anchor element
            var a = document.createElement('a');
            a.href = url;
            a.download = filename; 
            a.style.display = 'none';

            document.body.appendChild(a);
            a.click();

            // Cleanup
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            alert('Download completed successfully!');
            $('#myModal').modal('hide');
            $('#download-data')[0].reset(); 


        } else {
            console.error('Invalid or unexpected response type.');
        }
    },
    error: function(xhr, status, error) {
        console.error(xhr.responseText);
    }

});

});
</script>

<script>
    $(document).ready(function() {
        $('#myModal').on('hidden.bs.modal', function() {
            $('#download-data')[0].reset();
            $('#date2').removeAttr('min');
        });

        $('#date1').on('change', function() {
            var selectedDate = $(this).val();
            $('#date2').attr('min', selectedDate);
        });

});
</script>
@endsection

@section('pagejsready')
    $('#nav-admmissionenquiry').addClass('active');
@endsection

@section('pagejsinner')
@endsection
