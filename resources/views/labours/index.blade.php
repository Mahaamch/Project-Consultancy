@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Labours</h4>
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
                    <a href="#">Labours</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class=" card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Labour</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addLabour"
                                data-toggle="modal" data-target="#addLabourModal" onclick="Labour_register()">
                                <i class="fa fa-plus"></i>
                                New Labour
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_Labour">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Labour Modal -->
<div class="modal fade bd-example-modal-lg" id="addLabourModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Labour</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>

                <form method="POST" id="add_Labour_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg" id="div_labour_name">
                            <label for="emp_name">Labour Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="labour_name" class="form-control form-control-sm" id=""
                                required>
                            <small id="labour_name_message" class="form-text text-danger"></small>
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
                            <label for="avatar">Labour Picture</label>
                            <input type="file" name="labour_image" class="form-control form-control-sm" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="add_Labour_btn">Add
                            Labour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Edit Labour Modal -->
<div class="modal fade bd-example-modal-lg" id="editLabourModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Labour</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>

                <form method="POST" id="edit_Labour_form">
                    @csrf
                    <div class="row">
                        <input type="hidden" name="Labour_id" id="Labour_id">
                        <input type="hidden" name="Labour_image" id="Labour_image">
                        <div class="col-lg" id="div_labour_name">
                            <label for="emp_name">Labour Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="labour_name" class="form-control form-control-sm"
                                id="labour_name" required>
                            <small id="labour_name_message" class="form-text text-danger"></small>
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
                            <label for="avatar">Labour Image</label>
                            <input type="file" name="labour_image" class="form-control form-control-sm"
                                id="fileeditupload">
                        </div>
                        <div class="col-lg">
                            <div id="dveditPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="edit_Labour_btn">Update
                            Labour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showLabourmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Labour's Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Labour Name</th>
                        <td id="show_labour_name"></td>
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
                        <th>Labour Picture</th>
                        <td id="show_labour_image"></td>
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
    $('#addLabourModal').css('z-index', 1039);
    $('#editLabourModal').css('z-index', 1039);
    $('#areamodal-footer').addClass('bg-grey2');
    $('#areamodal-header').addClass('bg-grey2');
    $('#area_modal').removeClass('modal-lg');
    $('#area_modal').addClass('modal-dialog-centered');
    $('input[name=area_name]').focus();
});
$('#addareaModal').on('hidden.bs.modal', function() {
    $("#addLabourModal").css({
        opacity: 1
    });
    $("#editLabourModal").css({
        opacity: 1
    });
    $('#addLabourModal').css('z-index', 1041);
    $('#editLabourModal').css('z-index', 1041);
    $('#modal-footer').removeClass('bg-grey2');
    $('#modal-header').removeClass('bg-grey2');
    $('#area_modal').addClass('modal-lg');
    $('#area_modal').removeClass('modal-dialog-centered');
});

fillareadd();
fetchallLabour();

function fetchallLabour() {
    $.ajax({
        url: "{{route('fetchlaboursdata')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_Labour').html(res);
            $('#fetch-Labour').DataTable({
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

//add Labour
$('#add_Labour_form').submit(function(e) {
    e.preventDefault();
    let unq_contact = true;
    let unq_mail = true;
    let unq_cust = true;
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_Labour_btn').text('Adding...');
    $("#add_Labour_btn").prop('disabled', false);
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
        url: "{{route('addlabour')}}",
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
                    'Labour record has been added successfully',
                    'success'
                )
                fetchallLabour()
                $('#add_Labour_btn').text('Add Labour');
                $("#add_Labour_btn").prop('disabled', false);
                $('#add_Labour_form')[0].reset();
                $('#dvPreview').html("");
                $('#addLabourModal').modal('hide');
                fillareadd();
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
                $("#add_Labour_btn").prop('disabled', false);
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
                $("#add_Labour_btn").prop('disabled', false);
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
//edit Labour
$(document).on('click', '.editLabouricon', function(e) {
    e.preventDefault();
    let Labourid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editlabour')}}",
        data: {
            id: Labourid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#Labour_id').val(res.id);
            $("#labour_name").val(res.labour_name);
            $("#address").val(res.address);
            $("#contact").val(res.contact);
            $("#sec_contact").val(res.sec_contact);
            $("#contact_person_one").val(res.contact_person_one);
            $("#contact_person_two").val(res.contact_person_two);
            $("#third_contact").val(res.third_contact);
            $("#cnic").val(res.cnic);
            $("#email").val(res.email);
            if (res.labour_image) {
                $("#dveditPreview").html(`<a href="#" class="text-danger m-2 fa fa-times float-right remove_cust_img" id="${res.id}"></a><br><img src="storage/images/cust_supplier_images/${res.labour_image}" 
            class="avatar-img rounded mb-2"/>`);
            } else {
                $("#dveditPreview").html(`<img src="{{asset('user.webp')}}" 
            class="avatar-img rounded mb-2 "/>`);
            }
            $('#Labour_id').val(res.id);
            $('#Labour_image').val(res.labour_image);

            fillareaedit(res.area_id);



        }
    });
})
//update Labour data
$('#edit_Labour_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_Labour_btn').text('Updating...');
    $("#edit_Labour_btn").prop('disabled', false);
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
        url: "{{route('updatelabour')}}",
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
                    'Labour record has been Updated successfully',
                    'success'
                )
                fetchallLabour();
                $('#edit_Labour_btn').text('Update Labour');
                $("#edit_Labour_btn").prop('disabled', false);
                $('#edit_Labour_form')[0].reset();
                $('#dveditPreview').html("");
                $('#editLabourModal').modal('hide');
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
// delete Labour
$(document).on('click', '.deleteLabouricon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
    let catid = $(this).attr('id');
    swal({
        icon: "info", // <-- Change 'type' to 'icon'
        title: 'Are you sure?',
        text: "You won't be able to revert this record!",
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
                url: '{{route("Labourdelete")}}',
                data: {
                    id: catid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Labour Record has been deleted successfully.',
                            'success'
                        )
                        fetchallLabour();
                    }
                }
            });
        }
    });
});

$(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let cust_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showlabour')}}",
        data: {
            id: cust_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#show_labour_name").html(res.labour_name);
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
            $("#show_labour_image").html(`<img src="storage/images/cust_supplier_images/${res.cust.labour_image}"
            class="rounded" width="100px" height="100px"/>`);

        }
    });
});

function reset() {
    $("#add_Labour_form")[0].reset();
    $("#dvPreview").html('');
}
</script>
@endsection