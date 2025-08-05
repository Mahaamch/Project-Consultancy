@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Banks</h4>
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
                    <a href="#">Bank</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 l-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Bank</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addBank"
                                data-toggle="modal" data-target="#addBankModal">
                               
                                New Bank
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_Banks">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Bank Modal -->
<div class="modal fade bd-example-modal-lg" id="addBankModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="Bank_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="Bankmodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Bank</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form method="POST" id="add_Bank_form">
                    @csrf
                    <div class="row">
                        <!-- <div class="col-lg" >
                            <label for="fname">Registration Code &nbsp;<span class="text-danger">*</span></label>
                            <input type="text" id="reg_no" name="reg_no" class="form-control form-control-sm"
                                 required readonly>
                        </div> -->
                        <div class="col-lg" id="cat_Bank_div">
                            <label for="fname">Bank Name &nbsp;<span class="text-danger">*</span></label>
                            <input type="text" id="add_Bank_name" name="Bank_name" class="form-control form-control-sm"
                                 required id="Bank_name" >
                            <small id="Bank_name_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" >
                            <label for="fname">Short Name &nbsp;<span class="text-danger">*</span></label>
                            <input type="text"  name="short_name" class="form-control form-control-sm"
                                required id="short_name" >
                        </div>
                    </div>
            </div>
            <div class="modal-footer" id="Bankmodal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="add_Bank_btn">Add Bank</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!--Edit Bank Modal -->
<div class="modal fade bd-example-modal-lg" id="editBankModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Bank</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form method="POST" id="edit_Bank_form">
                    @csrf
                    <input type="hidden" name="bank_id" id="bank_id">
                    <div class="row">
                        <div class="col-lg" >
                            <label for="fname">Registration Code &nbsp;<span class="text-danger">*</span></label>
                            <input type="text" id="edit_reg_no" name="reg_no" class="form-control form-control-sm"
                                required readonly>
                        </div>
                        <div class="col-lg">
                            <label for="fname">Bank Name &nbsp;<span class="text-danger">*</span></label>
                            <input type="text" name="Bank_name" id="edit_Bank_name" class="form-control form-control-sm"
                                 required >
                            <small id="edit_Bank_name_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" >
                            <label for="fname">Short Name &nbsp;<span class="text-danger">*</span></label>
                            <input type="text"  name="short_name" class="form-control form-control-sm"
                               required id="edit_short_name">
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm btn-success" id="edit_Bank_btn">Update Bank</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//modal open sound
$(document).on('click', '#addBank', function(e) {
    $('#modelopen').trigger('play')
});

// fetch Banks
fetchallBanks();
/* generatestorecode(); */

function fetchallBanks() {
    $.ajax({
        url: "{{route('fetchBanks')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_Banks').html(res);
            $('#example').DataTable({
        "pageLength": 10,
        "ordering": false, // Disable sorting
    });
        }
    })
}

//edit Bank
$(document).on('click', '.editBankicon', function(e) {
    e.preventDefault();
    let Bankid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editBank')}}",
        data: {
            id: Bankid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            console.log(res);
            $('#bank_id').val(res.id);
            $('#edit_reg_no').val(res.reg_no);
            $('#edit_Bank_name').val(res.name);
            $('#edit_short_name').val(res.short_name);

        }
    });
})
//delete Bank
$(document).on('click', '.deletebankicon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
    let Bankid = $(this).attr('id');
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
                url: "{{route('Bankdelete')}}",
                data: {
                    id: Bankid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Bank has been deleted successfully.',
                            'success'
                        )
                        fetchallBanks();
                    }
                }

            })
        }
    })
})

//update Bank data
$('#edit_Bank_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: 'uniqueBank',
        data: {
            Bank: $('#Bank_name').val(),
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status == 1) {
                $('#edit_Bank_btn').text('Updating...');
                $("#edit_Bank_btn").prop('disabled', false);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt
                                    .total) * 100);
                                $(".progress-bar").width(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    method: 'post',
                    url: "{{route('updateBank')}}",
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
                                'Bank has been Updated successfully',
                                'success'
                            )
                            fetchallBanks();
                            $('#edit_Bank_btn').text('Update Bank');
                            $("#edit_Bank_btn").prop('disabled', false);
                            $('#edit_Bank_form')[0].reset();
                            $('#Bank_name_message').html("")
                            $('#editBankModal').modal('hide');
                        } else if (res.status === 202) {
                            swal(
                                'Warning!',
                                'Bank Name already exist!',
                                'warning'
                            )
                        } else if (res.status === 204) {
                            swal(
                                'Warning!',
                                'Short Name already exist!',
                                'warning'
                            )
                        }
                    }
                })

            } else {
                $('#edit_Bank_name_message').html("This Bank already exists in record")
            }
        }
    })
})

//add Bank
$('#add_Bank_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $.ajax({
        method: 'post',
        url: 'uniqueBank',
        data: {
            Bank: $('#add_Bank_name').val(),
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status == 1) {
                $('#add_Bank_btn').text('Adding...');
                $("#add_Bank_btn").prop('disabled', false);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt
                                    .total) * 100);
                                $(".progress-bar").width(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    method: 'POST',
                    url: "{{route('addBank')}}",
                    data: cd,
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
                                'Added!',
                                'Bank has been added successfully',
                                'success'
                            )
                            fetchallBanks();
                            /* generatestorecode(); */
                            $('#add_Bank_btn').text('Add Bank');
                            $("#add_Bank_btn").prop('disabled', false);
                            $('#add_Bank_form')[0].reset();
                            $('#Bank_name_message').html("")
                            $('#addBankModal').modal('hide');
                        } else if (res.status === 201) {
                            swal(
                                'Warning!',
                                'Bank Name already exist!',
                                'warning'
                            )
                        } else if (res.status === 202) {
                            swal(
                                'Warning!',
                                'Short Name already exist!',
                                'warning'
                            )
                        }
                    }
                })
            } else {
                $('#Bank_name_message').html("This Bank already exists in record")
            }
        }
    })
})

function generatestorecode() {
    $.ajax({
        url: 'bank_registration_generator',
        method: 'get',
        success: function(res) {
            $('#reg_no').val("BD-" + res.bank_detail_reg_no)
        }
    })
    return true;
}

function reset() {
    $("#add_Bank_form")[0].reset();
    $("#Bank_name_message").html('');
   /*  generatestorecode(); */
}
//-----------------------------------Input field validation------------------------------------------
function filterInput(event) {
    const input = event.target;
    const value = input.value;
    // Regular expression to allow only letters and symbols
    const regex = /^[a-zA-Z\s\.\,\-\!\@\#\$\%\^\&\*\(\)\_\+\=\[\]\{\}\;\:\'\"\\\/\?\>\<\~\`\|]*$/;
    if (!regex.test(value)) {
        input.value = value.slice(0, -1); // Remove the last character if it doesn't match the regex
    }
}
</script>
@endsection