@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Genders</h4>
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
                    <a href="#">Genders</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class=" card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add Gender</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addGender"
                                data-toggle="modal" data-target="#addModal">
                               
                                Add Gender
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive mt-2" id="show_all_genders">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Modal -->
<div class="modal fade bd-example-modal-lg" id="addModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Gender</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_form">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <label for="Store">Gender&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text"  maxlength="100" name="gender_name" class="form-control form-control-sm"
                                required>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-primary" id="add_btn">Add
                                    Gender</button>
                            </center>
                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>
</div>
<!--Update Modal -->
<div class="modal fade bd-example-modal-lg" id="editModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Gender</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="update_form">
                    @csrf
                    <input type="hidden" id="gender_id" name="gender_id">
                    <div class="row">
                        
                        <div class="col-md-12">
                            <label for="Store">Gender&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text"  maxlength="100" name="gender_name" id="gender_name"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-primary" id="update_btn">Update
                                    Gender</button>
                            </center>
                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection
@section('Scripts')
<script>
function reset() {
    $('#add_form')[0].reset();
    /* $('#branch_id').val('').trigger('change');
    $('#store_id').val('').trigger('change'); */
}
$(document).ready(function() {
    $("#add_form").on("submit", function(e) {
        $('#add_btn').attr('disabled', true);
        e.preventDefault();
        var data = new FormData(this);

        $.ajax({
            type: "POST",
            url: "{{route('addgender')}}",
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {

                if (response.status === 201) {
                    swal(
                        'Warning',
                        'Gender already Exist',
                        'warning'
                    )
                    $('#add_btn').attr('disabled', false);
                } else {
                    $("#addModal").modal('hide');
                    /* $('#branch_id').val('').trigger('change');
                    $('#store_id').val('').trigger('change'); */
                    $('#add_form')[0].reset();
                    swal({
                        title: 'Success',
                        text: 'Gender has been added successfully',
                        icon: 'success',
                    }).then(() => {
                        fetchgenders();
                        $('#add_btn').attr('disabled', false);
                    });
                    $(document).on('keydown', function(e) {
                        if (e.key === 'Enter') {
                            swal.close();
                        }
                    });

                }

            },
            error: function(error) {
                console.log(error)
                alert('Opps!..Something went wrong...!');
                $('#add_btn').attr('disabled', false);
            }
        });
    });
});
fetchgenders();

function fetchgenders() {
    $.ajax({
        url: '{{route("fetchgenders")}}',
        method: 'get',
        success: function(res) {
            $('#show_all_genders').html(res);
            $('#example').DataTable({
        "pageLength": 10,
        "ordering": false, // Disable sorting
    });
        }
    })
}
//edit pricing group
$(document).on('click', '.editicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editgender')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#gender_name").val(res.gender_name);
            $('#gender_id').val(res.id);
        }
    });
});

//Update 
$('#update_form').submit(function(e) {
    $('#update_btn').attr('disabled', true);
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: "{{route('updategender')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Gender has been Updated successfully',
                    'success'
                )
                fetchgenders();
                $('#editModal').modal('hide');
                $('#update_btn').attr('disabled', false);
            } else if (res.status === 201) {
                swal(
                    'Warning',
                    'Gender already Exist',
                    'warning'
                )
                $('#update_btn').attr('disabled', false);
            }
        }
    })
})
//delete 
$(document).on('click', '.deleteicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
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
                method: 'get',
                url: "{{route('deletegender')}}",
                data: {
                    id: id,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Gender has been deleted successfully.',
                            'success'
                        )
                        fetchgenders();
                    }

                }

            })
        }
    })
})
</script>
@endsection