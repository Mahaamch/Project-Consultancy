@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Access Control</h4>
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
                    <a href="#">Access Control</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 l-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Access Control</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addaccesscontrol"
                                data-toggle="modal" data-target="#addaccesscontrolModal">
                                <i class="fa fa-plus"></i>
                                Add Access Control
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive" id="show_all_accesscontrollist">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Access Control Modal -->
<div class="modal fade bd-example-modal-lg" id="addaccesscontrolModal" tabindex="-1" role="dialog"
    data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Access Control</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form method="POST" id="addformaccesscontrol">
                    @csrf
                    <div class="row">
                        <div class="col-md-4" id="cat_area_div">
                            <label for="fname">Role &nbsp;<span class="text-danger">*</span></label>
                            <Select class="form-control form-control-sm" name="role" required>
                                <option value="">Please Select</option>
                                @foreach($roles as $list)
                                <option value="{{$list->role_name}}">{{$list->role_name}}</option>
                                @endforeach
                            </Select>
                        </div>
                        <div class="col-md-4">
                            <br>
                            <label for="checkall"><input id="checkall" type="checkbox" name="checkAll"
                                    value="check all"> Check
                                All</label>
                        </div>
                        <div class="col-md-12">
                            <label style="font-size:14px;" for="">Modules <span style="color:red">*</span></label>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($modules as $module)
                        <div class="col-md-4">
                            <label>
                                <input type="checkbox" class="module-checkbox"
                                    data-submodules="{{ implode(',', $submodule->where('smod_mod_id', $module->id)->pluck('id')->toArray()) }}"
                                    name="module[]" value="{{ $module->id }}">
                                <b>{{ $module->mod_name }}</b>
                            </label>

                            @foreach($submodule->where('smod_mod_id', $module->id) as $sub)
                            <div class="col-md-12 ml-2">
                                <label>
                                    <input type="checkbox" data-module="{{ $module->id }}" name="submodule[]"
                                        value="{{ $sub->id }}">
                                    {{$sub->smod_name}}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                    <div class="modal-footer" id="areamodal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="add_btnaccesscontrol">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Update Access Control Modal -->
<div class="modal fade bd-example-modal-lg" id="updateaccesscontrolModal" tabindex="-1" role="dialog"
    data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Access Control</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form method="POST" id="editformaccesscontrol">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <label style="font-size:14px;" for="">Role </label>
                            <input type="text" readonly name="role" id="editrole"
                                style="height: 30px;font-size:14px;width: 100%;background-color:lightgray;border:1px">
                        </div>
                        <div class="col-md-4">
                            <br>
                            <label for="editcheckall"><input id="editcheckall" type="checkbox" name="checkAll"
                                    value="check all"> Check
                                All</label>
                        </div>
                        <div class="col-md-12">
                            <label style="font-size:14px;" for="">Modules <span style="color:red">*</span></label>
                        </div>
                    </div>
                    <div id="moduleAccessContainer">
                        <!-- Checkboxes and labels will be appended here -->
                    </div>
                    <div class="modal-footer" id="areamodal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="update_btnaccesscontrol">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<script>
/* Fetch Access control list */
fetchaccesscontrollist();

function fetchaccesscontrollist() {
    $.ajax({
        url: "{{ route('accesscontrols.fetchaccesscontrollist') }}",
        method: 'get',
        success: function(res) {
            $('#show_all_accesscontrollist').html(res);
            $('#example').DataTable({
                "pageLength": 10,
            });
        }
    })
}

function reset() {
    $("#addformaccesscontrol")[0].reset();
}
$(document).ready(function () {
    // Handle module checkbox change event
    $('.module-checkbox').change(function () {
        var moduleId = $(this).val();
        var submodules = $(this).data('submodules').split(',');

        // Update submodule checkboxes based on the module selection
        $('input[name="submodule[]"]').filter('[data-module="' + moduleId + '"]').prop('checked', this.checked);
    });

    // Handle check all checkbox
    $('#checkall').change(function () {
        $('input[name="module[]"]').prop('checked', this.checked);
        $('input[name="submodule[]"]').prop('checked', this.checked);
    });
});

//checkk all check boxes
$(document).ready(function() {
    $('#checkall').click(function() {
        $('input[name="module[]"], input[name="submodule[]"]').prop('checked', this.checked);
    });
});
//check main module and submodule
$(document).ready(function() {
    $('.module-checkbox').click(function() {
        var submodules = $(this).data('submodules').split(',');
        var isChecked = $(this).prop('checked');

        $.each(submodules, function(index, submodule) {
            $('input[name="submodule[]"][value="' + submodule + '"]').prop('checked',
                isChecked);
        });
    });
});
//check submodule and main module

$(document).ready(function() {
    $('.module-checkbox').click(function() {
        var isChecked = $(this).prop('checked');

        // Check/uncheck the corresponding main module checkbox
        $(this).closest('.col-md-4').find('input[name="module[]"]').prop('checked', isChecked);

        // Check/uncheck all submodule checkboxes
        $(this).closest('.col-md-4').find('input[name="submodule[]"]').prop('checked', isChecked);
    });

    $('input[name="submodule[]"]').click(function() {
        var isChecked = $(this).prop('checked');

        // Check/uncheck the corresponding main module checkbox
        $(this).closest('.col-md-4').find('input[name="module[]"]').prop('checked', isChecked);
    });
});
//add data
$(document).ready(function() {
    $("#addformaccesscontrol").on("submit", function(e) {
        e.preventDefault();
        $('#add_btnaccesscontrol').text('Adding..');
        $('#add_btnaccesscontrol').prop('disabled', true);
        var data = new FormData(this);

        $.ajax({
            type: "POST",
            url: "{{route('accesscontrols.storemoduleaccess')}}",
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {

                if (response.status === 202) {
                    swal(
                        'Warning',
                        "Access Control for this role already exist.You may Update its Access!",
                        'warning'
                    )
                    $('#add_btnaccesscontrol').text('Save');
                    $('#add_btnaccesscontrol').prop('disabled', false);
                } else if (response.status === 200) {
                    fetchaccesscontrollist();
                    $("#addaccesscontrolModal").modal('hide');
                    $('#addformaccesscontrol')[0].reset();
                    swal(
                        'Success',
                        'Access control of this role has been added successfully',
                        'success'
                    )
                    $('#add_btnaccesscontrol').text('Save');
                    $('#add_btnaccesscontrol').prop('disabled', false);

                }

            },
            error: function(error) {
                console.log(error)
                alert('Data not Saved');
            }
        });
    });
});
//For Edit & Update --------------------------------------------------------------------------------------
$(document).on('click', '.editicon', function(e) {
    e.preventDefault();
    let role = $(this).attr('role');

    $.ajax({
        method: 'get',
        url: "{{ route('accesscontrols.editschoolaccess') }}",
        data: {
            role: role,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            if (res.roleaccess != null) {
                if (res.roleaccess.acs_checkall != null) {
                    $("#editcheckall").prop('checked', true);
                } else {
                    $("#editcheckall").prop('checked', false);
                }
            } else {
                $("#editcheckall").prop('checked', false);
            }

            $('#editrole').val(res.roleaccess.acs_role);
            var moduleAccessContainer = $("#moduleAccessContainer");
            moduleAccessContainer.empty(); // Clear any existing content

            for (var i = 0; i < res.module_access_control.length; i++) {
                var module = res.module_access_control[i];
                var moduleId = module.id;

                var checkboxRow = $("<div>").addClass("row");
                var checkbox = $("<input>")
                    .attr("type", "checkbox")
                    .attr("id", "checkbox-" + moduleId)
                    .attr("name", "module_access[]")
                    .attr("value", moduleId);

                if (res.access_module_ids_with_active_access.includes(moduleId)) {
                    checkbox.prop("checked", true);
                }

                var label = $("<label>")
                    .text(module.mod_name)
                    .attr("for", "checkbox-" + moduleId)
                    .css("font-weight", "bold");

                var colDiv = $("<div>").addClass("col-md-3");
                checkbox.addClass("mr-2");
                label.addClass("d-inline-block");
                colDiv.append(checkbox).append(label);
                checkboxRow.append(colDiv);
                moduleAccessContainer.append(checkboxRow);

                //  Correct submodule filtering using 'smod_mod_id'
                var submodules = res.submodule.filter(submodule => submodule.smod_mod_id === moduleId);

                if (submodules.length > 0) {
                    var submoduleCheckboxRow = $("<div>").addClass("row");

                    for (var j = 0; j < submodules.length; j++) {
                        var submodule = submodules[j];

                        var submoduleCheckbox = $("<input>")
                            .attr("type", "checkbox")
                            .attr("id", "submodule-checkbox-" + submodule.id)
                            .attr("name", "submodule_access[]")
                            .attr("value", submodule.id)
                            .attr("data-module", moduleId);

                        if (res.access_acs_smod_ids_with_active_access.includes(submodule.id)) {
                            submoduleCheckbox.prop("checked", true);
                        }

                        var submoduleLabel = $("<label>")
                            .text(submodule.smod_name)
                            .attr("for", "submodule-checkbox-" + submodule.id);

                        var submoduleColDiv = $("<div>").addClass("col-md-3");
                        submoduleCheckbox.addClass("mr-2");
                        submoduleLabel.addClass("d-inline-block");
                        submoduleColDiv.append(submoduleCheckbox).append(submoduleLabel);
                        submoduleCheckboxRow.append(submoduleColDiv);
                    }

                    moduleAccessContainer.append(submoduleCheckboxRow);
                }
            }

            // Check All functionality (move this outside the loop)
            $("#editcheckall").off('click').on('click', function() {
                var isChecked = $(this).prop("checked");
                $("input[name='module_access[]']").prop("checked", isChecked);
                $("input[name='submodule_access[]']").prop("checked", isChecked);
            });

            // Module checkbox toggles submodule checkboxes
            moduleAccessContainer.off('change', 'input[name="module_access[]"]').on('change', 'input[name="module_access[]"]', function() {
                var moduleId = $(this).val();
                var submoduleCheckboxes = $('input[name="submodule_access[]"][data-module="' + moduleId + '"]');
                submoduleCheckboxes.prop('checked', $(this).prop('checked'));
            });
        }
    });
});
//Update data
$('#editformaccesscontrol').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#update_btnaccesscontrol').attr('disabled', true);
    $.ajax({
        method: 'post',
        url: "{{ route('accesscontrols.updateaccesscontrol') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Access Control has been updated successfully.',
                    'success'
                )
                fetchaccesscontrollist();
                $('#update_btnaccesscontrol').attr('disabled', false);
                $('#updateaccesscontrolModal').modal('hide');
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong!');
            $('#update_btnaccesscontrol').attr('disabled', false);
        }
    })
})
</script>
@endsection