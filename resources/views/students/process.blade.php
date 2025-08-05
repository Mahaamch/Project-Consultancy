@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Student Application Process List</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="{{route('dashboard')}}">
                        <i class="flaticon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Student Application Process List</a>
                </li>
            </ul>
        </div><br>
        <div class="row">
            <div class="col-md-12">
                <form id="processForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="cand_id" value="{{ $cand->id }}">
                    <input type="hidden" name="process_crs_id" value="{{ $crs_id }}">
                    <input type="hidden" name="process_uni_id" value="{{ $uni_id }}">
                    <input type="hidden" name="process_con_id" value="{{ $con_id }}">


                    <div class="row">
                        <div class="col-md-4">
                            <label>Student Name</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $cand->cand_name }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label>Passport #</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $cand->cand_passport }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label>Mobile #</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $cand->cand_mobile }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label>Email</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $cand->cand_email }}"
                                readonly>
                        </div>
                        <div class="col-md-4">
                            <label>Country</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $uni_country ?? 'N/A' }}" 
                            readonly>
                        </div>

                        <div class="col-md-4">
                            <label>University</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $uni_name }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label>Degree Level</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $level_name }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label>Course</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $course_name }}" readonly>
                        </div>
                    </div>
                    <div class="row">
                        @for($i=1; $i<=5; $i++) <div class="col-md-6">
                            <label>Document Name {{ $i }}</label>
                            <input type="text" name="doc_name{{ $i }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label>Document File {{ $i }}</label>
                        <input type="file" name="doc_file{{ $i }}" class="form-control form-control-sm">
                    </div>
                    @endfor
                    <div class="col-md-6">
                        <label>Process Date</label>
                        <input type="date" class="form-control form-control-sm" name="process_date" value="{{ $mytime }}" required>
                    </div>
                    <div class="col-md-6">
                        <label>Process By</label>
                        <input type="text" class="form-control form-control-sm" name="process_by" required>
                    </div>
                    <div class="col-md-6">
                        <label>Note</label>
                        <input type="text" class="form-control form-control-sm" name="processe_notes" required>
                    </div>
                    <div class="col-md-6">
                        <label>Process Status</label>
                        <select name="process_status" class="form-control form-control-sm" required>
                            <!-- <option value="Pending" >Pending</option> -->
                            <option value="In Progress" selected>In Progress</option>
                            <option value="Completed" >Completed</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-12 mt-3">
                        <button type="submit" id="save" class="btn btn-primary btn-sm">Process</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>

fetchallapplications();
function fetchallapplications() {
    $.ajax({
        url: "{{route('fetchallapplications')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_applications').html(res);
            $('#fetch-cand').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
$('#processForm').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "{{ route('students.storeprocess', $cand->id) }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                $('#successsound').trigger('play')
                swal(
                    'Added!',
                    'Record has been Updated successfully',
                    'success'
                )
                window.location.href = response.url;
            }
        },
        error: function(xhr) {
            alert('Something went wrong!');
            console.log(xhr.responseText);
        }
    });
});
</script>

@endsection