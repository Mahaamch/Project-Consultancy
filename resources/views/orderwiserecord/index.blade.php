@extends('layouts.master')
@section('content')
<div class="content">
	<div class="page-inner pt-1 pl-3">
		<div class="page-header m-0">
			<h4 class="page-title">Order Wise Record</h4>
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
					<a href="#">Order Wise Record</a>
				</li>
				
			</ul>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card  border-right border-bottom" style="border-top: 3px solid #00BFFF">
			
					<div class="card-body p-1">
						<div class="table-responsive" id="show_all_orders">	
						  <h6 class="text-center text-secondary ">Loading...</h6>
						</div>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>

<div class="modal fade" id="showorderinvoice" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Order Details</h5>
                <a class="btn btn-light text-capitalize border-0" id="print" data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                </a>
            </div>
            <div class="modal-body">
                <div class="container container1" id="Trade_view">
					<div class="text-center">
						<h4 class="text-primary"><b><u>Order Detail</u></b></h4>
					</div>
                    <b>
                        <h4 class="text-secondary" id="invoice_no">Invoice No.</h4>
                    </b>
                    <small class="text-primary">Order Booker :&nbsp;&nbsp;&nbsp;<span id="booker_name"></span></small> <br>
                    <small class="text-primary">Customer :&nbsp;&nbsp;&nbsp;<span id="cust_name"></span></small> <br>
                    <small class="text-primary">Customer Area :&nbsp;&nbsp;&nbsp;<span id="cust_area"></span></small> <br>
                    <small class="text-primary">Date :&nbsp;&nbsp;&nbsp;<span id="date_show"></span></small> <br><br>
                    <div class="table-responsive mb-4" id="trade_detail">
                        <h4 class="text-center">Loading...</h4>
                    </div>
                  
                </div>
            </div>
			<div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>    
            </div>
        </div>
    </div>
</div>
@endsection

@section('Scripts')
<script>
    fetchorderlist();

function fetchorderlist() {
    $.ajax({
        url: "{{route('orderwiserecord.fetchorderlist')}}",
        method: 'get',
        success: function(res) {
            console.log(res);
            $('#show_all_orders').html(res);
            $('#fetch-orderrecord').DataTable({
					"pageLength": 10,
					dom: 'Bfrtip',
					buttons: [
						'copy', 'csv', 'excel', 'pdf', 'print'
					]
				});
        }
    })
}

   // Show data //
   $(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('orderwiseinvc')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            
            $("#invoice_no").html(res.orderrecord.invoice_no);
            $("#booker_name").html(res.bookername.name);
            $("#cust_name").html(res.customer.cust_name);
            $("#cust_area").html(res.area.area);
            $("#date_show").html(res.orderrecord.date);
            $("#trade_detail").html(res.output);
            
          
        }
    });
});
</script>
@endsection
