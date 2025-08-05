@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Transporters</h4>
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
                    <a href="#">Transporters</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class=" card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Transporter</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addTransporter"
                                data-toggle="modal" data-target="#addTransporterModal" onclick="transport_register()">
                                <i class="fa fa-plus"></i>
                                New Transporter
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_Transporters">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Transporter Modal -->
<div class="modal fade bd-example-modal-lg" id="addTransporterModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Transporter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>
                <form method="POST" id="add_Transporter_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg" id="div_trans_name">
                            <label for="emp_name">Transporter Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="trans_name" class="form-control form-control-sm" id=""
                                required>
                            <small id="trans_name_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" id="div_cust_cnic">
                            <label for="phone">CNIC # &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" id="cust_cnic" required>
                            <small id="cust_cnic_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="email">Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-lg">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" class="form-control form-control-sm" id="cust_email">
                            <small id="cust_email_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact Person 1</label>
                            <input type="text" name="contact_person_one" class="form-control form-control-sm">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact 1</label>
                            <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact Person 2</label>
                            <input type="text" name="contact_person_two" class="form-control form-control-sm">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" id="">
                            <label for="contact">Contact 2&nbsp;</label>
                            <input type="tel" name="third_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="phone"> Address &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="address" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Transporter Picture</label>
                            <input type="file" name="trans_image" class="form-control form-control-sm" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="add_Transporter_btn">Add
                            Transporter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Edit Transporter Modal -->
<div class="modal fade bd-example-modal-lg" id="editTransporterModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Trannsproter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>

                <form method="POST" id="edit_Transporter_form">
                    @csrf
                    <div class="row">
                        <input type="hidden" name="transporter_id" id="transporter_id">
                        <input type="hidden" name="transporter_image" id="transporter_image">
                        <div class="col-lg" id="div_trans_name">
                            <label for="emp_name">Transporter Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="trans_name" class="form-control form-control-sm"
                                id="trans_name" required>
                            <small id="trans_name_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" id="div_cust_cnic">
                            <label for="phone">CNIC # &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" required id="cnic">
                            <small id="cust_cnic_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$" id="contact"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm" required
                                id="cust_contact">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" class="form-control form-control-sm" placeholder="E-mail"
                                id="email">
                            <small id="cust_email_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact Person 1</label>
                            <input type="text" name="contact_person_one" class="form-control form-control-sm"
                                id="contact_person_one">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact 1</label>
                            <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                id="sec_contact">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact Person 2</label>
                            <input type="text" name="contact_person_two" class="form-control form-control-sm"
                                id="contact_person_two">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg" id="">
                            <label for="contact">Contact 2&nbsp;</label>
                            <input type="tel" name="third_contact" id="third_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="phone">Address &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="address" id="address" class="form-control form-control-sm"
                                required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Transporter Image</label>
                            <input type="file" name="trans_image" class="form-control form-control-sm"
                                id="fileeditupload">
                        </div>
                        <div class="col-lg">
                            <div id="dveditPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="edit_transporter_btn">Update
                            Transporter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showtransportermodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Transporter's Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Transporter Name</th>
                        <td id="show_trans_name"></td>
                        <th>Contact</th>
                        <td id="show_contact"></td>
                    </tr>
                    <tr>
                        <th>CNIC</th>
                        <td id="show_cnic"></td>
                        <th>E-mail</th>
                        <td id="show_email"></td>
                    </tr>
                    <tr>
                        <th>Contact Person 1</th>
                        <td id="show_contact_person_one"></td>
                        <th>Contact 1</th>
                        <td id="show_sec_contact"></td>

                    </tr>
                    <tr>
                        <th>Contact Person 2</th>
                        <td id="show_contact_person_two"></td>
                        <th>Contact 2</th>
                        <td id="show_third_contact"></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td id="show_address"></td>
                    </tr>
                    <tr>
                        <th>Transporter Picture</th>
                        <td id="show_trans_image"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//  area
$("#addareaModal").on('shown.bs.modal', function() {
    $("#addcustomerModal").css({
        opacity: 0.3
    });
    $("#editcustomerModal").css({
        opacity: 0.3
    });
    $('#addTransporterModal').css('z-index', 1039);
    $('#editTransporterModal').css('z-index', 1039);
    $('#areamodal-footer').addClass('bg-grey2');
    $('#areamodal-header').addClass('bg-grey2');
    $('#area_modal').removeClass('modal-lg');
    $('#area_modal').addClass('modal-dialog-centered');
    $('input[name=area_name]').focus();
});
$('#addareaModal').on('hidden.bs.modal', function() {
    $("#addTransporterModal").css({
        opacity: 1
    });
    $("#editTransporterModal").css({
        opacity: 1
    });
    $('#addTransporterModal').css('z-index', 1041);
    $('#editTransporterModal').css('z-index', 1041);
    $('#modal-footer').removeClass('bg-grey2');
    $('#modal-header').removeClass('bg-grey2');
    $('#area_modal').addClass('modal-lg');
    $('#area_modal').removeClass('modal-dialog-centered');
});

fillareadd();
fetchallTransporters();

function fetchallTransporters() {
    $.ajax({
        url: "{{route('fetchTransportersdata')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_Transporters').html(res);
            $('#fetch-transporters').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
//area dropdown fill
function fillareadd() {
    $.ajax({
        url: "{{route('fetchareadata')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select Customer Area--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].area + '</option>';
            }
            $('#areacombobox').html(output);
            $('#editareacombobox').html(output);
        }
    })
}

//add transporter
$('#add_Transporter_form').submit(function(e) {
    e.preventDefault();
    let unq_contact = true;
    let unq_mail = true;
    let unq_cust = true;
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_Transporter_btn').text('Adding...');
    $("#add_Transporter_btn").prop('disabled', false);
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
        method: 'POST',
        url: "{{route('addTransporter')}}",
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
                swal(
                    'Added!',
                    'Transporter record has been added successfully',
                    'success'
                )
                fetchallTransporters()
                $('#add_Transporter_btn').text('Add Transporter');
                $("#add_Transporter_btn").prop('disabled', false);
                $('#add_Transporter_form')[0].reset();
                $('#dvPreview').html("");
                $('#addTransporterModal').modal('hide');
                fillareadd();
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
                $("#add_Transporter_btn").prop('disabled', false);
            } else if (res.status === 405) {
                swal(
                    'Warning!',
                    'Contact already exist!',
                    'warning'
                )
            } else if (res.status === 409) {
                swal(
                    'Warning!',
                    'CNIC already exist!',
                    'warning'
                )
            } else if (res.status === 406) {
                swal(
                    'Warning!',
                    'NTN No. already exist!',
                    'warning'
                )
                $("#add_Transporter_btn").prop('disabled', false);
            }
        }
    })

})

//add area
$('#add_area_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $.ajax({
        method: 'post',
        url: 'uniquearea',
        data: {
            area: $('#add_area_name').val(),
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status == 1) {
                $('#add_area_btn').text('Adding...');
                $("#add_area_btn").prop('disabled', true);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt
                                    .total) * 100);
                                $(".progress-bar").width(percentComplete +
                                    '%');
                            }
                        }, false);
                        return xhr;
                    },
                    method: 'POST',
                    url: "{{route('addarea')}}",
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
                                'Area has been added successfully',
                                'success'
                            )
                            fillareadd();
                            $('#add_area_btn').text('Add Area');
                            $("#add_area_btn").prop('disabled', false);
                            $('#add_area_form')[0].reset();
                            $('#area_name_message').html("")
                            $('#addareaModal').modal('hide');
                        }

                    }
                })
            } else {
                $('#area_name_message').html("This area already exists in record")
            }
        }
    })
})

//edit area dropdown fill
function fillareaedit(addid) {
    $.ajax({
        url: "{{route('fetchareadata')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select Customer Area--</option>';
            for (i = 0; i < res.length; i++) {
                if (res[i].id === addid) {
                    output += '<option value="' + res[i].id + '" selected>' + res[i].area + '</option>';
                } else {
                    output += '<option value="' + res[i].id + '">' + res[i].area + '</option>';
                }
            }
            $('#editareacombobox').html(output);
        }
    })
}
//edit transporter
$(document).on('click', '.edittransportericon', function(e) {
    e.preventDefault();
    let transporterid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editTransporter')}}",
        data: {
            id: transporterid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#transporter_id').val(res.id);
            $("#trans_name").val(res.trans_name);
            $("#address").val(res.address);
            $("#contact").val(res.contact);
            $("#sec_contact").val(res.sec_contact);
            $("#contact_person_one").val(res.contact_person_one);
            $("#contact_person_two").val(res.contact_person_two);
            $("#third_contact").val(res.third_contact);
            $("#cnic").val(res.cnic);
            $("#email").val(res.email);
            if (res.trans_image) {
                $("#dveditPreview").html(`<a href="#" class="text-danger m-2 fa fa-times float-right remove_cust_img" id="${res.id}"></a><br><img src="storage/images/cust_supplier_images/${res.trans_image}" 
            class="avatar-img rounded mb-2"/>`);
            } else {
                $("#dveditPreview").html(`<img src="{{asset('user.webp')}}" 
            class="avatar-img rounded mb-2 "/>`);
            }
            $('#transporter_id').val(res.id);
            $('#transporter_image').val(res.trans_image);

            fillareaedit(res.area_id);
        }
    });
})
//update transporter data
$('#edit_Transporter_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_Transporter_btn').text('Updating...');
    $("#edit_Transporter_btn").prop('disabled', false);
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
        url: "{{route('updateTransporter')}}",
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
                    'Transporter record has been Updated successfully',
                    'success'
                )
                fetchallTransporters();
                $('#edit_Transporter_btn').text('Update transporter');
                $("#edit_Transporter_btn").prop('disabled', false);
                $('#edit_Transporter_form')[0].reset();
                $('#dveditPreview').html("");
                $('#editTransporterModal').modal('hide');
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'Contact number already exist!',
                    'warning'
                )
            } else if (res.status === 204) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
            } else if (res.status === 205) {
                swal(
                    'Warning!',
                    'CNIC already exist!',
                    'warning'
                )
            }
        }
    })
})
//delete transporter
$(document).on('click', '.deletetransportericon', function(e) {
    e.preventDefault();
    let transporterid = $(this).attr('id');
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
                url: "{{route('Transporterdelete')}}",
                data: {
                    id: transporterid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Transporter Record has been deleted successfully.',
                            'success'
                        )
                        fetchallTransporters();
                    }
                }
            })
        }
    })
})
$(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let cust_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showTransporter')}}",
        data: {
            id: cust_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#show_trans_name").html(res.trans_name);
            $("#show_fathername").html(res.fathername);
            $("#show_email").html(res.email);
            $("#show_contact").html(res.contact);
            $("#show_sec_contact").html(res.sec_contact);
            $("#show_third_contact").html(res.third_contact);
            $("#show_cnic").html(res.cnic);
            $("#show_address").html(res.address);
            $("#show_editareacombobox").html(res.area_id);
            $("#show_contact_person_two").html(res.contact_person_two);
            $("#show_contact_person_one").html(res.contact_person_one);
            $("#show_trans_image").html(`<img src="storage/images/cust_supplier_images/${res.cust.trans_image}"
            class="rounded" width="100px" height="100px"/>`);
        }
    });
});

function reset() {
    $("#add_Transporter_form")[0].reset();
    $("#dvPreview").html('');
}
</script>
@endsection