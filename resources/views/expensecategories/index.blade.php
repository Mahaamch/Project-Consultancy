@extends('layouts.master')
@section('content')

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Expense Categories</h4>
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
                    <a href="#">Expense Category</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 ">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Category</h4>
                            <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addcat" data-toggle="modal"
                                data-target="#addExpenseCategoryModal">
                                <i class="fa fa-plus"></i>
                                New Category
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive" id="show_all_categories">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modals -->
<div class="modal fade bd-example-modal-lg" id="addExpenseCategoryModal" tabindex="-1" role="dialog"  data-backdrop="static" aria-hidden="true">
	<div class="modal-dialog modal-lg" id="cat_modal" role="document">
		<div class="modal-content">
			<div class="progress" style="height: 3px;">
				<div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="" data-original-title="78%"></div>
			</div>
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Add New Category</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"  onclick="reset();">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p class="small">Make sure you fill them all</p>
				<form method="POST" id="add_category_form">
				@csrf
				<div class="row">
					<div class="col-lg">
					<label for="fname">Category Name&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
					<input type="text" name="cat_name" class="form-control form-control-sm" required>
					</div>
				</div>	
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary btn-sm" id="add_category_btn">Add Category</button>	
			</div>
			</form>
		</div>
	</div>
</div>
<!--Edit Category Modal -->
<div class="modal fade bd-example-modal-lg" id="editExpenseCategoriesModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="edit_category_form">
                    @csrf
                    <input type="hidden" name="cat_id" id="cat_id">
                    <div class="row">
                        <div class="col-lg">
                            <label for="fname">Category Name&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cat_name" id="cat_name" class="form-control form-control-sm"
                                 required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success btn-sm" id="edit_category_btn">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//modal open sound
$(document).on('click', '#addcat', function(e) {
    $('#modelopen').trigger('play')
});
// fetchcategories
fetchallcategories();

function fetchallcategories() {
    $.ajax({
        url: '{{route('fetchexpensecategories')}}',
        method: 'get',
        success: function(res) {
            $('#show_all_categories').html(res);
            $('#add-row').DataTable({
					"pageLength": 10,
					dom: 'Bfrtip',
					buttons: [
						'copy', 'csv', 'excel', 'pdf', 'print'
					]
				});
        }
    })
}

//editcategory
$(document).on('click', '.editcategoryicon', function(e) {
    $('#modelopen').trigger('play')
    e.preventDefault();
    let catid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: '{{route('editexpensecategory')}}',
        data: {
            id: catid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#cat_id').val(res.id);
            $('#cat_name').val(res.expcat_name);

        }
    });
})
//delete employee
$(document).on('click', '.deletecategoryicon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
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
                url: '{{route('expcatdelete')}}',
                data: {
                    id: catid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Category has been deleted successfully.',
                            'success'
                        )
                        fetchallcategories();
                    }
                }

            })
        }
    })
})

//update employee data
$('#edit_category_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_category_btn').text('Update Category');
    $("#edit_category_btn").prop('disabled', false);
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
        url: '{{route('updateexpensecategory')}}',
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
                    'Category has been Updated successfully',
                    'success'
                )
                fetchallcategories();
                $('#edit_category_btn').text('Update Category');
                $("#edit_category_btn").prop('disabled', false);
                $('#edit_category_form')[0].reset();
                $('#editExpenseCategoriesModal').modal('hide');
            }
            else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This Expense Category already exist!',
                    'warning'
                )
            } 
        }
    })
})

//add categories
$('#add_category_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#add_category_btn').text('Add Category');
    $("#add_category_btn").prop('disabled', false);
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
        url: '{{route('addexpensecategory')}}',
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
                    'Category has been added successfully',
                    'success'
                )
                fetchallcategories();
                $('#add_category_btn').text('Add Category');
                $("#add_category_btn").prop('disabled', false);
                $('#add_category_form')[0].reset();
                $('#addExpenseCategoryModal').modal('hide');
            }
            else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This Expense category already exist!',
                    'warning'
                )
            } 

        }

    })
})
function reset() {
    $("#add_category_form")[0].reset();
}
</script>
@endsection