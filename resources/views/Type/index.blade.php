@extends('layouts.master')
@section('content')
<div class="content">
	<div class="page-inner pt-1 pl-3">
		<div class="page-header m-0">
			<h4 class="page-title">Degree Type</h4>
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
					<a href="#">Degree Type</a>
				</li>
				
			</ul>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card  border-right border-bottom" style="border-top: 3px solid #6E11B0">
					<div class="card-header p-1 pl-2">
						<div class="d-flex align-items-center">
							<h4 class="card-title">Add New Degree Type</h4>
							<button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addtype" data-toggle="modal" data-target="#addtypeModal">
								<i class="fa fa-plus"></i>
								New Degree Type
							</button>
						</div>
					</div>
					<div class="card-body p-1">
						<div class="table-responsive" id="show_all_types">	
						  <h6 class="text-center text-secondary ">Loading...</h6>
						</div>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>
<!--Add Type Modal -->
<div class="modal fade bd-example-modal-lg" id="addtypeModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="type_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="typemodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Degree Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="add_type_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="fname">Degree Type&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" id="add_type_name" name="type_name" class="form-control form-control-sm" required>
                            <small id="type_name_message" class="form-text text-danger"></small>
                        </div>
                    </div>
					<div class="modal-footer" id="typemodal-footer">
						
						<button type="submit" class="btn btn-sm btn-primary" id="add_type_btn">Add Degree Type</button>
					</div>
				</form>
			</div>
        </div>
    </div>
</div>
<!--Edit Type Modal -->
<div class="modal fade bd-example-modal-lg" id="edittypeModal" tabindex="-1" role="dialog"  data-backdrop="static" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="progress" style="height: 3px;">
				<div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="" data-original-title="78%"></div>
			</div>
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Edit Type</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p class="small text-danger">Mandatory fields are labled with *</p>
				<form method="POST" id="edit_type_form">
				@csrf
				<input type="hidden" name="type_id" id="type_id">
				<div class="row">
					<div class="col-lg">
					<label for="fname">Degree Type &nbsp;<span class="text-danger"> *</span></label>
					<input type="text" name="type_name" id="type_name" class="form-control form-control-sm" required>
					<small id="edit_type_name_message" class="form-text text-danger"></small>	
				</div>
				</div>	
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-sm btn-success" id="edit_type_btn">Update Degree Type</button>	
			</div>
			</form>
		</div>
	</div>
</div>	
@endsection
@section('Scripts')
   <script>
	let unique=false;
	   //modal open sound
	   $(document).on('click','#addtype',function(e){
      $('#modelopen').trigger('play')
	   });
     // fetch types
       fetchalltypes();
		function fetchalltypes()
		{
			$.ajax({
				url:'{{route('fetchtypes')}}',
				method:'get',
				success:function(res){
					$('#show_all_types').html(res);
					$('#add-type').DataTable({
					"pageLength": 10,
					dom: 'Bfrtip',
					buttons: [
						'copy', 'csv', 'excel', 'pdf', 'print'
					]
				});
				}
			})
		}

		//edit type
		$(document).on('click','.edittypeicon',function(e){
		$('#edit_type_name_message').html('')
		e.preventDefault();
       let typeid=$(this).attr('id');
       $.ajax({
         method:'get',
         url:'{{route('edittype')}}',
         data:{
           id:typeid,
           _token:'{{csrf_token()}}'
         },
         success:function(res){
         $('#type_id').val(res.id);
         $('#type_name').val(res.type);
          
         }
       });
     })
	  //delete type
	  $(document).on('click','.deletetypeicon',function(e){
       e.preventDefault();
     $('#warningsound').trigger('play');
       let typeid=$(this).attr('id');
       swal({
		icon : "info",
		title: 'Are you sure?',
		text: "You won't be able to revert this record!",
		type: 'warning',
		buttons:{
			cancel: {
				visible: true,
				className: 'btn btn-danger'
			},confirm: {
				text : 'Yes, delete it!',
				className : 'btn btn-success'
			}
		}
        }).then((Delete) => {
          if (Delete) {
           $.ajax({
             method:'post',
             url:'{{route('typedelete')}}',
             data:{
               id:typeid,
               _token:'{{csrf_token()}}'
             },
             success:function(res)
             {
               if(res.status===200)
               {
                 $('#successsound').trigger('play')
                 swal(
                 'Deleted!',
                 'Degree Type has been deleted successfully.',
                 'success'
                 )
               fetchalltypes();
               }
             }

           })
          }
        })
     })

	  //update Type data
	  $('#edit_type_form').submit(function(e){
       e.preventDefault();
       const fd=new FormData(this);
	   if(uniquetype($('#type_name').val()))
		{
			$('#edit_type_btn').text('Updating...');
			$("#edit_type_btn").prop('disabled', true);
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
				method:'post',
				url:'{{route('updatetype')}}',
				data:fd,
				cache:false,
				processData:false,
				contentType:false,
				beforeSend: function(){
				$(".progress-bar").width('0%');
				},
				success:function(res){
				$(".progress-bar").width('0%');
				if(res.status===200)
				{
					$('#successsound').trigger('play')
						swal(
						'Updated!',
						'Degree Type has been Updated successfully',
						'success'
						)
						fetchalltypes();
						$('#edit_type_btn').text('Update Type'); 
						$("#edit_type_btn").prop('disabled', false);
					$('#edit_type_form')[0].reset();
					$('#edittypeModal').modal('hide');
				}
						
					
				}
			})
		}else{$('#edit_type_name_message').html('This type already exists')}

     })

		//add Type
		$('#add_type_form').submit(function(e){
			e.preventDefault();
			const cd=new FormData(this);
			if(uniquetype($('#add_type_name').val()))
			{
				$('#add_Type_btn').text('Adding...');
				$("#add_Type_btn").prop('disabled', true);
				$.ajax({
					xhr: function() 
					{
						var xhr = new window.XMLHttpRequest();
						xhr.upload.addEventListener("progress", function(evt) {
							if (evt.lengthComputable) {
								var percentComplete = ((evt.loaded / evt.total) * 100);
								$(".progress-bar").width(percentComplete + '%');
							}
						}, false);
						return xhr;
					},
					method:'POST',
					url:'{{route('addtype')}}',
					data:cd,
					cache:false,
					processData:false,
					contentType:false,
					beforeSend: function(){
					$(".progress-bar").width('0%');
					},
					success:function(res){
						$(".progress-bar").width('0%');
						if(res.status===200){
							$('#successsound').trigger('play')
							swal(
							'Added!',
							'Degree Type has been added successfully',
							'success'
							)
							fetchalltypes();
						$('#add_type_btn').text('Add Type');
						$("#add_type_btn").prop('disabled', false);
						$('#type_name_message').html('')
						$('#add_type_form')[0].reset();
						$('#addtypeModal').modal('hide');
						}		
					}
				})
			}else{$('#type_name_message').html('This type already exists')}
		})

		function uniquetype(unique_type)
		{
			var unique;
			$.ajax({
				method:'post',
				url:'uniquetype',
				async: false,
				data:{
                     type:unique_type,
					 _token:'{{csrf_token()}}',
				},success:function(res){
                    if(res.status=='unique'){unique=JSON.parse(true)} 
					else if(res.status=='non-unique'){unique=JSON.parse(false)}
				}
			});
			return unique;
		}
		function reset() 
	{
    $("#add_type_form")[0].reset();
    $("#type_name_message").html('');
	}
    </script>
@endsection



