@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pl-3 pt-1">
        <div class="page-header m-0">
            <h4 class="page-title">Order Booker</h4>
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
                    <a href="#">Order Booker</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add Order Booker</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addcustomer"
                                data-toggle="modal" data-target="#addorderbooker">
                                <i class="fa fa-plus"></i>
                                New Order Booker
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_booker">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add booker Modal -->
<div class="modal fade bd-example-modal-lg" id="addorderbooker" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Order Booker</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>
                <form  id="addform">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name"> Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="name" class="form-control form-control-sm"
                                placeholder="Order Booker Name"  required>
                        </div>
                      
                    </div>
                    <div class="my-2">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="E-mail"
                            >

                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact 1&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact1" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" required >
            
                        </div>
                        <div class="col-lg">
                            <label for="phone">CNIC</label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" placeholder="CNIC" >
                            
                        </div>
                  
                    </div>
                    <div class="row">
                     
                            <div class="col-lg">
                                <label for="phone">Password</label>
                                <input type="password" name="password" id="password"   class="form-control form-control-sm" required>

                    </div>

                        <div class="col-lg">
                            <label for="phone">Confirm Password</label>
                            <input type="password" name="confirmPassword" id="confirmPassword"  class="form-control form-control-sm" required>
                            
                        </div>
                        
                </div>
                   
                    <label for="phone">Select Area &nbsp;<strong class="text-danger">*</strong></label>
                    <select class="form-control form-control-sm areasSelect"  style="width:100%" name="areas[]" multiple required>
                        @foreach($areas as $area)
                          <option value="{{$area->area}}">{{$area->area}}</option>
                        @endforeach
                      </select>
                  
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="pic" id="image11" class="form-control form-control-sm" >
                            <p id="picture_error11" style="display:none; color:#FF0000;">
                                Invalid Image Format! Image Format Must Be JPG, JPEG or
                                PNG.
                            </p>
                        </div>
        
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="add_booker_btn">Add Order Booker</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!--Update Booker Modal -->
<div class="modal fade bd-example-modal-lg" id="editmodal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Order Booker</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>
                <form  id="updateform">
                    @csrf
                    <input type="hidden" id="booker_id" name="booker_id">
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name"> Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="name" class="form-control form-control-sm"
                                placeholder="Order Booker Name"  id="edit_name" required>
                        </div>
                   
                    </div>
                    <div class="my-2">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" id="edit_email"  class="form-control form-control-sm" placeholder="E-mail"
                            >

                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact 1&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact1" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" required id="edit_contact1" >
            
                        </div>
                   
                    </div>
                    <div class="row">
                     
                        <div class="col-lg">
                            <label for="phone">CNIC</label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" placeholder="CNIC" id="edit_cnic">
                            
                        </div>
                    </div>
                    
                    <label for="phone">Select Area &nbsp;<strong class="text-danger">*</strong></label>
                    <select class="form-control form-control-sm areasSelect" style="width:100%" id="edit_area" name="areas[]" multiple required >
                     
                        @foreach($areas as $area)
                          <option value="{{$area->area}}">{{$area->area}}</option>
                        @endforeach
                      </select>
                  
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="pic" class="form-control form-control-sm" >
                        </div>
                        <span id=edit_img></span>
        
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="edit_booker_btn">Update Order Booker</button>
            </div>
            </form>
        </div>
    </div>
</div>
{{-- show modal --}}
<div class="modal fade" id="showmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Order Booker Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <span id="b_img"></span>
                    <tr>
                        <th>Name</th>
                        <td id="b_name"></td>
                        <th>CNIC</th>
                        <td id="b_cnic"></td>
                    </tr>
                    <tr>
                        <th>E-mail</th>
                        <td id="b_email"></td>
                        <th>Contact 1</th>
                        <td id="b_contatc1"></td>
                    </tr>
                  
                    <tr>
                        <th>Area</th>
                        <td id="b_area"></td>
                        <th>Picture</th>
                       
                    </tr>
                    
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')

<script>
/* Fetch Category */
fetchorderbooker();

function fetchorderbooker() {
    $.ajax({
        url: "{{route('orderbooker.fetchorderbooker')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_booker').html(res);
            $('#fetch-orderbooker').DataTable({
					"pageLength": 10,
					dom: 'Bfrtip',
					buttons: [
						'copy', 'csv', 'excel', 'pdf', 'print'
					]
				});
        }
    })
}


//Add Category
$(document).ready(function() {
    $("#addform").on("submit", function(e) {
       
        $('#add_booker_btn').prop('disabled', true);
       
        e.preventDefault();
        var data_category = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{route('addbooker.store')}}",
            data: data_category,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                if (response.status === 202) {
                    swal(
                        'Warning',
                        'Email Already Exist!',
                        'warning'
                    )
                    $('#add_booker_btn').prop('disabled', false);
                }
                else if(response.status === 404){
                    swal(
                        'Warning',
                        'Passwords do not match!',
                        'warning'
                    )
                    $('#add_booker_btn').prop('disabled', false);
                }
                
                else if(response.status === 200) {
                    $("#addorderbooker").modal('hide');
                    $('#addform')[0].reset();
                    swal(
                        'Success',
                        'Order Booker detail has been added successfully',
                        'success'
                    )

                    $('#add_booker_btn').prop('disabled', false);
                    fetchorderbooker();
                }

            },
            error: function(error) {
                console.log(error)
                alert('Data not Saved');
            }
        });
    });
});

	//edit order Booker 
    $(document).on('click', '.editbookericon', function(e) {

  e.preventDefault();
  let bookerid = $(this).attr('id');
  $.ajax({
    method: 'get',
    url: '{{ route('orderbooker.edit') }}',
    data: {
      id: bookerid,
      _token: '{{ csrf_token() }}'
    },
    success: function(res) {
      $('#booker_id').val(res.id);
      $('#edit_name').val(res.name);
      $('#edit_email').val(res.email);
      $('#edit_contact1').val(res.contact);
      $('#edit_cnic').val(res.cnic);
      $('#edit_address').val(res.address);
      
      // Set the selected options in the multiple select dropdown
      var areas = res.area.split(','); // Assuming the areas are stored as a comma-separated string
      
      $('#edit_area option').each(function() {
        if (areas.includes($(this).val())) {
         $(this).prop('selected', true);
     
        } else {
          $(this).prop('selected', false);
        
        }
      });
      
      if (res.pic) {
                $("#edit_img").html(`<img height="50px" width="50px" src="Booker/${res.pic}" 
            class="avatar-img rounded  mt-3 w-75 h-75"/>`);
            } else if(res.pic =='')
             {
                $("#edit_img").html(`<img src="{{asset('Booker/dummy.png')}}" 
            class="avatar-img rounded mt-3 w-75 h-75 "/>`);
            }
    }
  });
});

//Update Booker
$('#updateform').submit(function(e) {
    $('#edit_booker_btn').attr('disabled', true);
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: "{{route('orderbooker.update')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $('#editmodal').modal('hide');
                $('#updateform')[0].reset();
                swal(
                    'Updated!',
                   'Order Booker detail has been updated Successfully',
                    'success'
                )
                $('#edit_booker_btn').attr('disabled', false);
                fetchorderbooker();
               
            } else if (res.status === 404) {
                swal(
                    'Warning',
                    'Category Already Exist!',
                    'warning'
                )
                $('#edit_booker_btn').attr('disabled', false);
                $('#edit_booker_btn').text('Update');
                $('#edit_booker_btn').prop('disabled', false);
            }

        }
    })
})

//delete Category
$(document).on('click', '.deletebookericon', function(e) {
    e.preventDefault();
    let bookerid = $(this).attr('id');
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
                url: "{{route('orderbooker.delete')}}",
                data: {
                    id: bookerid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Order Booker detail deleted sucessfully.',
                            'success'
                        )
                        fetchorderbooker();
                    } else {
                        swal(
                            'Warning',
                            'You have not permission to delete this!.',
                            'warning'
                        )
                    }
                }


            })
        }
    })
})

$('#add_booker_btn').prop("disabled", true);
var a=0;
//binds to onchange event of your input field
$('#image11').bind('change', function() {
if ($('#add_booker_btn').attr('disabled',false)){
	$('#add_booker_btn').attr('disabled',false);
	}
var ext = $('#image11').val().split('.').pop().toLowerCase();
if ($.inArray(ext, ['gif','png','jpg','jpeg']) == -1){
	$('#picture_error11').slideDown("slow");

	a=0;
	}else{
	var picsize = (this.files[0].size);
	if (picsize > 307200){
	$('#picture_error11').slideDown("slow");
    $('#add_booker_btn').prop("disabled", true);
	a=0;
	}else{
	a=1;
	$('#picture_error11').slideUp("slow");
	}

	if (a==1){
		$('#add_booker_btn').attr('disabled',false);
		}
}
});
    

     /// Multi selected 
     $(document).ready(function() {
      $('.areasSelect').select2();
    });

////reset modal
    function reset() 
	{
    $('.areasSelect').reset();
    $("#addform")[0].reset();

	}

       // view Ordre booker

   $(document).on('click', '.showIcon', function(e) {
        e.preventDefault();
        
        let booker_id = $(this).attr('id');
   
       $.ajax({
            method: 'get',
            url: "{{route('orderbooker.view')}}",
            data: {
                id: booker_id,
                _token: '{{csrf_token()}}'
            },
            success: function(res) {
                $('#b_name').html(res.name);    
                $('#b_email').html(res.email);   
                $('#b_contatc1').html(res.contact);   
                $('#b_cnic').html(res.cnic);   
                $('#b_address').html(res.address);   
                $('#b_area').html(res.area);   
                if (res.pic != "") {
                $("#b_img").html(`<img width="100px" height="100px" src="{{asset('Booker/${res.pic}')}}" 
            class="rounded"/>`);
            }
             else if(res.pic == "")
             {
                $("#b_img").html(`<img width="100px" height="100px" src="{{asset('Booker/dummy.png')}}" 
                  class="rounded"/>`);
            }
            
            }
        });
      });
 
</script>
@endsection