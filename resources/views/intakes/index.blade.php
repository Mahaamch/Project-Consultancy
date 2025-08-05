@extends('layouts.master')
@section('content')

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Intakes</h4>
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
                    <a href="#">Intakes</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">


                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="row">


                            <div class="col-md-12">
                                <br>
                                <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2 float-right"
                                    data-toggle="modal" data-target="#addintakeModal">
                                    Add Intake
                                </button>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive mt-2" id="show_all_intakes">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addintakeModal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="intake_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Intake</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" id="add_intake_form">
                    @csrf
                    <div class="row">
                        <!-- Intake Field -->
                        <div class="col-md-6">
                            <label for="intake">Intake <span style="color:red">*</span></label>
                            <input type="text" required id="intake" name="intake" class="form-control form-control-sm">
                        </div>

                        <!-- Intake Status Dropdown -->
                        <div class="col-md-6">
                            <label for="intake_status">Intake Status <span style="color:red">*</span></label>
                            <select name="intake_active_status" class="form-control form-control-sm" required>
                                <option value="">Select Status</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Processed">Processed</option>
                                <option value="Active">Active</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="add_intake_btn">Add Intake</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!--Edit intake Modal -->
<div class="modal fade bd-example-modal-lg" id="editintakeModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Intake</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="edit_inatke_form">
                    @csrf
                    <input type="hidden" name="intake_id" id="intake_id">
                    <div class="row">
                        <!-- Intake Field -->
                        <div class="col-md-6">
                            <label for="intake">Intake <span style="color:red">*</span></label>
                            <input type="text" required id="edit_intake_name" name="intake"
                                class="form-control form-control-sm">
                        </div>

                        <!-- Intake Status Dropdown -->
                        <div class="col-md-6">
                            <label for="intake_status">Intake Status <span style="color:red">*</span></label>
                            <select name="intake_active_status" id="edit_intake_active_status"
                                class="form-control form-control-sm" required>
                                <option value="">Select Status</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Processed">Processed</option>
                                <option value="Active">Active</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-success" id="edit_intake_btn">Update
                            Intake</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')

<script>
$(document).ready(function() {
    $("#add_intake_form").on("submit", function(e) {
        e.preventDefault();
        $("#add_intake _btn").prop('disabled', true);
        var data = new FormData(this);

        $.ajax({
            type: "POST",
            url: "{{ route('addintake') }}",
            data: data,

            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 400) {
                    $("#add_intake _btn").prop('disabled', false);
                    swal(
                        'Warning',
                        'This intake already exist!',
                        'warning'
                    )
                    fetchintakes();

                } else if (response.status === 200) {

                    swal(
                        'Success',
                        'Intake added successfully',
                        'success'
                    )
                    $("#addintakeModal").modal('hide');
                    $('#add_intake_form')[0].reset();
                    fetchintakes();
                    location.reload();
                }  
            },
            error: function(error) {
                $("#add_intake _btn").prop('disabled', false);
                console.log(error)
                alert('Something went wrong, Please contact to development team');
            }
        });
    });
});

function reset() {
    $('#add_intake_form')[0].reset();
}
fetchintakes();

function fetchintakes() {
    $.ajax({
        url: 'fetchintakes',
        method: 'get',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_intakes').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false,
            });

        },
        error: function(xhr, status, error) {
            // Handle error
            console.error(xhr.responseText);
        }
    });
}
//delete employee
$(document).on('click', '.deleteintakeicon', function(e) {
    e.preventDefault();
    let catid = $(this).attr('id');
    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "You won't be able to revert this record!",
        type: 'warning',
        buttons: {
            cancel: {
                visible: true,
                className: 'btn btn-danger'
            },
            confirm: {
                text: 'Yes, delete it!',
                className: 'btn btn-success'
            }
        }
    }).then((Delete) => {
        if (Delete) {
            $.ajax({
                method: 'post',
                url: "{{route('intakedelete')}}",
                data: {
                    id: catid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Intake has been deleted successfully.',
                            'success'
                        )
                        fetchintakes();
                    }
                }

            })
        }
    })
})
/* edit */
$(document).on('click', '.editintakeicon', function(e) {
    $('#modelopen').trigger('play')
    e.preventDefault();
    let catid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editintake')}}",
        data: {
            id: catid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#intake_id').val(res.id);
            $('#edit_intake_name').val(res.intake_name);
            $('#edit_intake_active_status').val(res.intake_active);

        }
    });
})
/* update */
$('#edit_inatke_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_intake_btn').text('Updating...');
    $("#edit_intake_btn").prop('disabled', false);
    $.ajax({
        xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    var percentComplete = ((evt.loaded / evt.total) * 100);
                    $(".progress-bar").width(percentComplete + '%');
                }
            }, false);
            return xhr;
        },
        method: 'post',
        url: "{{route('updateintake')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            if (res.status === 200) {
                $('#successsound').trigger('play')
                swal(
                    'Updated!',
                    'Intake has been Updated successfully',
                    'success'
                )
                fetchintakes();
                $('#edit_intake_btn').text('Update Intake');
                $("#edit_intake_btn").prop('disabled', false);
                $('#edit_inatke_form')[0].reset();
                $('#editintakeModal').modal('hide');
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This intake already exist!',
                    'warning'
                )
            }


        }
    })
})
</script>
@endsection