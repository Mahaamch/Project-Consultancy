@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
        <h4 class="page-title">Trading List</h4>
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
                    <a href="#">Trading List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                                <h4 class="card-title">Trading List</h4>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_trading">	
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Show Modal -->
<div class="modal fade" id="showtrademodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Trading Details</h5>
                <a class="btn btn-light text-capitalize border-0" id="print" data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                </a>
            </div>
            <div class="modal-body">
                <div class="container container1" id="Trade_view">
					<div class="text-center">
						<h4 class="text-primary"><b><u>Trading Detail</u></b></h4>
					</div>
                    <b>
                        <h4 class="text-secondary" id="invoice_no">Invoice No.</h4>
                    </b>
                    <small class="text-primary">Supplier :&nbsp;&nbsp;&nbsp;<span id="supplier_name"></span></small> <br>
                    <small class="text-primary">Customer :&nbsp;&nbsp;&nbsp;<span id="cust_name"></span></small> <br>
                    <small class="text-primary">Date :&nbsp;&nbsp;&nbsp;<span id="date_show"></span></small> <br><br>
                    <div class="table-responsive mb-4" id="trade_detail">
                        <h4 class="text-center">Loading...</h4>
                    </div>
                    <div class="text-left">
                        <b>Total Cost:&nbsp;&nbsp;&nbsp;<span id="total_cost"></span></b> <br>
                        <b>Total Sale:&nbsp;&nbsp;&nbsp;<span id="total_sale"></span></b> <br>
                        <b>Profit:&nbsp;&nbsp;&nbsp;<span id="profit"></span></b> <br>
                        <b>Order Total:&nbsp;&nbsp;&nbsp;<span id="trade_total"></span></b> 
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
    $(document).ready(()=>{
        fetchalltrade();
    })
    const fetchalltrade=()=>{
        $.ajax({
            url:'fetchalltrade',
            method:'get',
            success:(res)=>{
                $('#show_all_trading').html(res);
                $('#trade').DataTable( {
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
        url: "{{route('trade.showtrade')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#invoice_no").html(res.trade.invoice_no);
            $("#supplier_name").html(res.supplier.supp_name);
            $("#cust_name").html(res.customer.cust_name);
            $("#date_show").html(res.trade.date);
            $("#trade_detail").html(res.output);
            $("#total_cost").html(res.trade.total_cost);
            $("#total_sale").html(res.trade.sale_price);
            $("#profit").html(res.trade.profit);
            $("#total_sale").html(res.trade.total_sale);
            $("#trade_total").html(res.trade.payable);
        }
    });
});
</script>
@endsection