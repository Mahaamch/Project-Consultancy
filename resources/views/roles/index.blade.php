@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Roles List</h4>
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
                    <a href="#">Roles List</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 l-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Roles List</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addrole"
                                data-toggle="modal" data-target="#addroleModal">
                                <i class="fa fa-plus"></i>
                                Add Role
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive" id="show_all_roleslist">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modals -->
<div class="modal fade bd-example-modal-lg" id="addroleModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form method="POST" id="add_role_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="fname">Role&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="role" class="form-control" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="add_role_btn">Add Role</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Update Modals -->
<div class="modal fade bd-example-modal-lg" id="editroleModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form method="POST" id="edit_role_form">
                    @csrf
                    <input type="hidden" name="role_id" id="role_id">
                    <div class="row">
                        <div class="col-lg">
                            <label for="fname">Role&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="role" id="role" class="form-control" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="update_role_btn">Update Role</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//add role
$('#add_role_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $("#add_role_btn").prop('disabled', false);
    $.ajax({
        
        method: 'POST',
        url: "{{route('roles.store')}}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        
        success: function(res) {
            
            if (res.status === 200) {
                
                swal(
                    'Added!',
                    'Role has been added successfully',
                    'success'
                )
                fetchroleslist();
                
                $("#add_role_btn").prop('disabled', false);
                $('#add_role_form')[0].reset();
                $('#addroleModal').modal('hide');
            } else if (res.status === 201) {
                swal(
                    'Warning!',
                    'This role already exist!',
                    'warning'
                )
            }

        }

    })
})
// fetchroleslist
fetchroleslist();

function fetchroleslist() {
    $.ajax({
        url: "{{route('roles.fetchroleslist')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_roleslist').html(res);
            $('#example').DataTable({
                "pageLength": 10,
            });
        }
    })
}
//editcategory
$(document).on('click', '.editroleicon', function(e) {
    e.preventDefault();
    let roleid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('roles.edit')}}",
        data: {
            id: roleid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#role_id').val(res.id);
            $('#role').val(res.role_name);

        }
    });
})
//update employee data
$('#edit_role_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $("#update_role_btn").prop('disabled', false);
    $.ajax({
       
        method: 'post',
        url: "{{route('roles.update')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        
        success: function(res) {
            if (res.status === 200) {
                
                swal(
                    'Updated!',
                    'Role has been updated successfully',
                    'success'
                )
                fetchroleslist();
                $("#update_role_btn").prop('disabled', false);
                $('#editroleModal').modal('hide');
            } else if (res.status === 201) {
                swal(
                    'Warning!',
                    'This role already exist!',
                    'warning'
                )
            }
        }
    })
})
//delete employee
$(document).on('click', '.deleteroleicon', function(e) {
    e.preventDefault();
    let roleid = $(this).attr('id');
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
                url: "{{route('roles.delete')}}",
                data: {
                    id: roleid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200)
                    {
                        swal(
                            'Deleted!',
                            'Role has been deleted successfully.',
                            'success'
                        )
                        fetchroleslist();
                    }
                    else
                    {
                        swal(
                            'Warning!',
                            'You have not permission to delete this role!.',
                            'warning'
                        )
                    }
                }

            })
        }
    })
})
</script>
@endsection