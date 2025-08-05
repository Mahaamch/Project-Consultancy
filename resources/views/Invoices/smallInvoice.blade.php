<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="{{asset('assets/js/plugin/webfont/webfont.min.js')}}" media="all"></script>
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{asset('assets/css/fonts.min.css')}}']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>

	<!-- CSS Files -->
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}" media="all">
	<link rel="stylesheet" href="{{asset('assets/css/atlantis.min.css')}}" media="all">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="{{asset('assets/css/demo.css')}}" media="all">
	<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">

<!-- Select2 CSS --> 
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> 
<link href="{{asset('assets/css/select2.min.css')}}" rel='stylesheet' type='text/css'>
</head>
<body>
    <div class="col-md-12">
        <div class="row">
            <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                <img src='' class="img-fluid">
            </div>
        </div>
        <div class="text-center mb-3">
            <div id="comp_logo_name">
                <h4 class="pt-0 mt-3"><strong>'.$rcpt_name.'</strong></h4>
            </div>
            <h5>'.$rcpt_address.'</h5>
            <h6>'.$rcpt_contact.'</h6>
            <p></p>
        </div>
    </div>
    <div class="d-flex">
        <div class="col-sm-7">
            <ul class="list-unstyled float-left">
                <li class="text-muted">Customer :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                <li class="text-muted">Served By:&nbsp;<span style="color:#5d9fc5 ;">'.$sale->name.'</span></li>
                <li class="text-muted">Receipt # :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
            </ul>
        </div>
        <div class="col-sm-5">
            <ul class="list-unstyled float-right">
            <li class="text-muted"><span
            class="fw-bold">Date:&nbsp;</span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'</li>
            <li class="text-muted">Ph #</i>&nbsp;'.$sale->contact.'</li>
            </ul>
        </div>
    </div>
    <div class="d-flex">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>Order summary</strong></h3>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table style="width:100%" class="table-sm table-striped table-bordered table-condensed">
                            <thead style="background-color:#84B0CA ;" class="text-white">
                                <tr>
                                    <td><strong>Description</strong></td>
                                    <td class="text-center"><strong>Qty</strong></td>
                                    <td class="text-center"><strong>Price</strong></td>
                                    <td class="text-right"><strong>Total Price</strong></td>
                                </tr>
                            </thead>
                            <tbody>';
                                foreach($saledetail as $key=>$data){
                                    $total_qty+=$data->qty;
                                    $invoice.='
                                    <tr>
                                        <td>'.$data->product_name.'</td>
                                        <td class="text-center">'.$data->qty.'</td>
                                        <td class="text-center">'.$data->fretail_price.'</td>
                                        <td class="text-right">'.$data->total_fretailprice.'</td>
                                    </tr>';
                                }                 
                                $invoice.='
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td><b>Total Items</b></td>
                                    <td class="text-center"> <b>'.$total_qty.'</b></td>
                                    <td class="text-center"></td>
                                    <td class="text-right">'.$sale->order_total.'</td>
                                </tr>
                            </tfoot>
                        </table>
                        <hr>
                    </div>
                    <div class="d-flex">
                        <div class="col-sm-12 text-left">
                            <table class"table-sm table-condensed">
                                <tbody>
                                    <tr>
                                        <td>Order Total :</td>
                                        <td class="text-right pl-4">'.$sale->order_total.'</td>
                                    </tr>
                                    <tr>
                                        <td>Discount :</td>
                                        <td class="text-right pl-4">'.$sale->discount.'</td>
                                    </tr>
                                    <tr>
                                        <td>Previous Balance :</td>
                                        <td class="text-right pl-4">'.$old_balance.'</td>
                                    </tr>
                                    <tr>
                                        <td>Net Payable :</td>
                                        <td class="text-right pl-4">'.($sale->total_amount +$old_balance).'</td>
                                    </tr>
                                    <tr>
                                        <td>Received :</td>
                                        <td class="text-right pl-4">'.$sale->payment_amount.'</td>
                                    </tr>
                                    <tr>
                                        <td>Change :</td>
                                        <td class="text-right pl-4">'.($sale->payment_amount-($sale->total_amount +$old_balance)).'</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>';
                            $invoice.=
                                DNS1D::getBarcodeSVG($invoiceNo, "C128",1.4,50);                                
                            $invoice.=' 
                        </center>
                    </div>
                    <div>
                        <div class="col-xl-6 mx-auto mt-2">
                            <h5 class="text-center m-0">Thank you for your visit</h5>
                            <h6 class="text-center m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="text-center m-0">Technic Mentors | 0300-4900046</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>';
    

        <div class="col-md-12">
            <div class="row">
                <div id="invoice_logo" class="mb-2 mx-auto">
                    <img src='.$image.' class="img-fluid" style="max-width:120px;max-height:120px">
                </div>
            </div>
            <div class="text-center my-2">
                <div id="comp_logo_name" class="mt-2">
                    <h4 class=""><strong>'.$rcpt_name_urdu.'</strong></h4>
                </div>
                <h5>'.$rcpt_address_urdu.'</h5>
                <h6>'.$rcpt_contact.'</h6>
                <p></p>
            </div>
        </div>
        <div class="d-flex">
            <div class="col-sm-7">
                <ul class="list-unstyled float-left">
                    <li class="text-muted">کسٹمر :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                    <li class="text-muted">نمائندہ :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->name.'</span></li>
                    <li class="text-muted">رسید نمبر :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
                </ul>
            </div>      
            <div class="col-sm-5">
                <ul class="list-unstyled float-right">
                <li class="text-muted"><span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'<span> : تاریخ</li>
                <li class="text-muted"><span>'.$sale->contact.'</span> : فون نمبر</li>
                </ul>
            </div>
        </div>
        <div class="d-flex">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>Order summary</strong></h3>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table style="width:100%" class="table-sm table-striped table-bordered table-condensed">
                                <thead style="background-color:#84B0CA ;" class="text-white">
                                    <tr>
                                        <td class="text-center"><strong>ٹوٹل</strong></td>
                                        <td class="text-center"><strong>قیمت</strong></td>
                                        <td class="text-center"><strong>مقدار</strong></td>
                                        <td class="text-right"><strong>تفصیل</strong></td>
                                    </tr>
                                </thead>
                                <tbody>';
                                    foreach($saledetail as $key=>$data){
                                        $total_qty+=$data->qty;
                                        $invoice.='
                                        <tr>
                                        <td class="text-center">'.$data->total_fretailprice.'</td>
                                        <td class="text-center">'.$data->fretail_price.'</td>
                                        <td class="text-center">'.$data->qty.'</td>
                                        <td class="text-right">'.$data->product_name.'</td>
                                        </tr>';
                                    }                 
                                    $invoice.='
                                </tbody>
                                <tfoot>
                                    <tr>
                                    <td class="text-center">'.$sale->order_total.'</td>
                                    <td class="text-center"> <b>'.$total_qty.'</b></td>
                                    <td class="text-center"></td>
                                    <td class="text-right"><b>ٹوٹل آئٹم</b></td>
                                    </tr>
                                </tfoot>
                            </table>
                            <hr>
                        </div>
                        <div class="d-flex">
                            <div class="ml-auto text-right">
                                <table class="table-sm table-condensed">
                                    <tbody>
                                        <tr>
                                            <td class="text-right pr-4">'.$sale->order_total.'</td>
                                            <td>: آرڈر ٹوٹل</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right pr-4">'.$sale->discount.'</td>
                                            <td>: ڈسکاؤنٹ</td>
                                        </tr>
                                        <tr>
                                        <td class="text-right pr-4">'.$old_balance.'</td>
                                            <td>: سابقہ بقایا</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right pr-4">'.$sale->total_amount.'</td>
                                            <td>: قابل ادائیگی</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right pr-4">'.$sale->payment_amount.'</td>
                                            <td>: وصول</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right pr-4">'.$sale->change_amount.'</td>
                                            <td>: بقایا جات</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-12 mb-4">
                            <hr>
                            <center>';
                                $invoice.=
                                    DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                $invoice.=' 
                            </center>
                        </div>
                        <div>
                            <div class="col-xl-6 mx-auto mt-2">
                                <h5 class="text-center m-0">Thank you for your visit</h5>
                                <h6 class="text-center m-0"><b>Software Developed with love by</b></h6>
                                <h6 class="text-center m-0">Technic Mentors | 0300-4900046</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }
</body>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
	<script src="{{asset('assets/js/core/popper.min.js')}}"></script>
	<script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>

	<!-- jQuery UI -->
	<script src="{{asset('assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js')}}"></script>
	<script src="{{asset('assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js')}}"></script>

	<!-- jQuery Scrollbar -->
	<script src="{{asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js')}}"></script>


	<!-- Chart JS -->
	<script src="{{asset('assets/js/plugin/chart.js/chart.min.js')}}"></script>

	<!-- jQuery Sparkline -->
	<script src="{{asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js')}}"></script>

	<!-- Chart Circle -->
	<script src="{{asset('assets/js/plugin/chart-circle/circles.min.js')}}"></script>

	<!-- Datatables -->
	<script src="{{asset('assets/js/plugin/datatables/datatables.min.js')}}"></script>

	<!-- Bootstrap Notify -->
	<script src="{{asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js')}}"></script>

	<!-- jQuery Vector Maps -->
	<script src="{{asset('assets/js/plugin/jqvmap/jquery.vmap.min.js')}}"></script>
	<script src="{{asset('assets/js/plugin/jqvmap/maps/jquery.vmap.world.js')}}"></script>

	<!-- Sweet Alert -->
	<script src="{{asset('assets/js/plugin/sweetalert/sweetalert.min.js')}}"></script>
	<script src="{{asset('assets/js/select2.min.js')}}" type='text/javascript'></script>
	<!-- Atlantis JS -->
	<script src="{{asset('assets/js/atlantis.min.js')}}"></script>

	<!-- Atlantis DEMO methods, don't include it in your project! -->
	<script src="{{asset('assets/js/setting-demo.js')}}"></script>
<!-- 	<script src="{{asset('assets/js/demo.js')}}"></script> -->
	<script src="{{asset('assets/js/printThis.js')}}"></script>
	<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
	<!-- datatable -->
	<script >
	    $(":input").inputmask();	
	</script>
	<!-- cahs register check -->
	<script>
		$(".cashclose").on('click',function(){
			$.ajax({
				url:'{{route('chkclose')}}',
				method:'get',
				success:function(res)
				{
					if(res.status===200)
					{
                      window.location.href="cashclose";
					}else if(res.status===404)
					{
						swal
						(
							'Warning!',
							'Cash register has not been open yet',
							'error'
						)
					}
				}
			})
		})		
	</script>
	<!-- //ajax calls -->
	<script src="{{asset('ajax/pos.js')}}"></script>
	<script src="{{asset('ajax/reports.js')}}"></script>
	<script src="{{asset('ajax/uniquevalidations.js')}}"></script>

<!-- Select2 JS --> 
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function(){
 
 // Initialize select2
 $("#selUser").select2();

 // Read selected option
 $('#but_read').click(function(){
   var username = $('#selUser option:selected').text();
   var userid = $('#selUser').val();

   $('#result').html("id : " + userid + ", name : " + username);

 });
});
</script>
<!-- printing -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/printThis/1.15.0/printThis.min.js" integrity="sha512-d5Jr3NflEZmFDdFHZtxeJtBzk0eB+kkRXWFQqEc1EKmolXjHm2IKCA7kTvXBNjIYzjXfD5XzIjaaErpkZHCkBg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>  

<script>
    $(document).ready(function () {
       //searchable dropdown
	   $(".search-dropdown").select2();
    });

</script>
</html>