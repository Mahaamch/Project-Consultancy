
/* General Ledger */
$('#ledger_report').on('click', function(e) {
    e.preventDefault();

    var from = $('#ledgerfrom').val();
    var to = $('#ledgerto').val();

    $.ajax({
        url: 'fetchledger',
        method: 'get',
        data: {
            from: from,
            to: to,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {
            $('#reportmodal').modal('show');
            $('#rpt_body').html(res.output);
            $('#rpt_name').html(res.rpt_name);
        }
    })
})

// <-------------------------Customer List--------------------------->

$(document).on('click','#printrptbtn',function(){
   /*  $('#printreport').printThis(); */
     const printCss = `
    @page {
      size: A4;
      margin: 0.6in;
    }
   
    
    .header {
      position: fixed;
      top: 0;
      width: 100%;
      text-align: center;
      font-size: 16px;
    }
    body {
        font-size: 22px; /* Add your desired font size here */
      }
    .page-break {
      page-break-before: always;
    }
    `;

   /*   .with-header-endpage {
      width: 100%;
    }
   .endpage {
        position: fixed;
        bottom: -45%;
        width: 100%;
        text-align: center;
        margin-left:20%;
      }
      .endpage::after {
        content: "Software Developed with love by Technic Mentors | +923 111 122 144";
        color: black;
      font-size: 14px;
      } */

    const printContents = document.getElementById("printreport").outerHTML;
    /* const endpage = document.getElementById("endpage").outerHTML; */
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<div>' + printContents + '</div>' /* + '<div class="endpage">' +'<center>' + endpage+'</center>' + '</div>' */

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    // Calculate the number of records per page (adjust as needed)
    const recordsPerPage = 37;
    const recordElements = $('.record'); // Assuming each record has a class 'record'

    for (let i = recordsPerPage; i < recordElements.length; i += recordsPerPage) {
        recordElements[i - 1].classList.add('page-break');
    }

    window.print();
    location.reload();

    window.onafterprint = function() {
        document.body.innerHTML = originalContents;
        document.head.removeChild(printStyleElement);
    };
}) 


//payment receipt print
$(document).on('click','#printrcptbtn',function(){
    $('#printpayreceipt').printThis();
})

$('#print_trade_report').on('click',function(e){
e.preventDefault();

route_url="fetchalltradereport";
    $.ajax
    ({
    url:route_url,
    method:'get',
    success:function(res){
        $('#rpt_body').html(res.output);
        $('#reportmodal').modal('show');
        $('#rpt_name').html(res.rpt_name);
        $('#rpt_footer').html(`<strong style="color:black;">Total Trade Orders :</strong>&nbsp;${res.total}</strong>`);
    }
})
})

$('#print_cust_area_report').on('click',function(e){
    e.preventDefault();
  
    var area =$('#cust_area').val();
    
    $.ajax({
        url:'fetchcustareareport',
        method:'get',
        data:{
          area:area,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res){
            $('#reportmodal').modal('show');
            $('#rpt_body').html(res.output);
            $('#rpt_name').html(res.rpt_name);
        }
    })
    })
$('#print_cust_type_report').on('click',function(e){
    e.preventDefault();
  
    var type =$('#cust_type').val();
    
    $.ajax({
        url:'fetchcusttypereport',
        method:'get',
        data:{
          type:type,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res){
            $('#reportmodal').modal('show');
            $('#rpt_body').html(res.output);
            $('#rpt_name').html(res.rpt_name);
        }
    })
    })
// inactive customers 
$('#inactive').on('click',function(e){

    e.preventDefault();
    route_url="fetchinactivecust";
    $.ajax
    ({
        url:route_url,
        method:'get',
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_name').html("Inactive Customers");
            $('#reportmodal').modal('show');
        }
    })
})
// customer
getcustids()
function getcustids()
{
    $.ajax({
        url:'loadcust_id',
        method:'get',
        success:function(res)
        {
            $('#firstcustid').html(res.fst_dd);
            $('#lastcustid').html(res.lst_dd);
        }
    })
}

$('#print_cust_report').on('click',function(e){
    e.preventDefault();
    route_url="fetchcustList";
    $.ajax
    ({
        url:route_url,
        method:'get',
    success:function(res){
        $('#rpt_body').html(res.output);
        $('#rpt_name').html(res.rpt_name);
        $('#rpt_footer').html(`<strong style="color: black;">Total Students :&nbsp;${res.total}</strong>`);
        $('#reportmodal').modal('show');
    }
})
})


// <---------------------------Supllier List------------------------->
//get supp_ids
function getsuppids()
{
    $.ajax({
        url:'loadsupp_id',
        method:'get',
        success:function(res)
        {
            $('#firstsuppid').html(res.fst_dd);
            $('#lastsuppid').html(res.lst_dd);
        }
    })
}

// Fetch Supplier List
$('#print_supp_report').on('click',function(e){
e.preventDefault();
e.preventDefault();
    route_url="fetchsuppliers";
    $.ajax
    ({
    url:route_url,
    method:'get',
    success:function(res){
        $('#rpt_body').html(res.output);
        $('#rpt_name').html(res.rpt_name);
        $('#rpt_footer').html(`<strong style="color: black;">Total Suppliers :&nbsp;${res.total}</strong>`);
        $('#reportmodal').modal('show');
    }

})
})

// <--------------------employee List---------------------->

//get supp_ids
function getempids()
{
    $.ajax({
        url:'loademp_id',
        method:'get',
        success:function(res)
        {
            $('#firstempid').html(res.fst_dd);
            $('#lastempid').html(res.lst_dd);
        }
    })
}

//get employee Report
$('#print_emp_report').on('click',function(e){
    e.preventDefault();
    route_url="fetchemployees";
    $.ajax
    ({
        url:route_url,
        method:'get',
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`<strong style="color: black;">Total Employees :&nbsp;${res.total}</strong>`);
            $('#reportmodal').modal('show');
        }
    
    })
})

// <------------------------products list-------------------------->

function getcategories()
{
    $.ajax({
        url:'loadcat_id',
        method:'get',
        success:function(res)
        {
            $('#prod_cat_id').html(res);
        }
    })
}

//get Product Report
$('#print_prod_report').on('click',function(e){
    e.preventDefault();
    var cat=null;
    if($("#cat_prod:checked").val()) {
        cat=$('#prod_cat_id').val();
	}
    $.ajax
    ({
        url:'fetchproducts',
        method:'post',
        data:
        {
            category:cat,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            if(cat)
            {
                $('#rpt_param').html(`<strong style="color: black;">Category : &nbsp;${$("#prod_cat_id option:selected").text()}</strong>`);
            }
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`<strong style="color: black;">Total Products :&nbsp;${res.total}</strong>`);
            $('#reportmodal').modal('show');
        }
    
    })
})

// <------------------------Stock Movement------------------------>

//get Stock Movement Report
$('#print_stockmovement_report').on('click',function(e){
    e.preventDefault();
    var from=$('#stock_rpt_dtp_from').val();
    var to=$('#stock_rpt_dtp_to').val();
    var status=$('#stock_status').val();
    $.ajax
    ({
        url:'fetchstock',
        method:'post',
        data:
        {
            from:from,
            to:to,
            status:status,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black;">Status : &nbsp;${status}</strong>`);
            $('#rpt_from').html(`<strong style="color: black;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_to').html(`<strong style="color: black;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`<strong style="color: black;">Total Products :&nbsp;${res.total}</strong>`);
            $('#reportmodal').modal('show');
        }
    
    })
})

//<----------------Below Order Report----------------------->

//get Below Order Report
$('#blw_order_btn').on('click',function(e){
    e.preventDefault();
   
    $.ajax
    ({
        url:'fetchreorder',
        method:'get',
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`<strong style="color: black;">Total Reorder Products :&nbsp;${res.total}</strong>`);
            $('#reportmodal').modal('show');
        }
    
    })
})

//<-----------------------Expired products-------------------->

//get Expired Products Report
$('#expr_products_btn').on('click',function(e){
    e.preventDefault();
   
    $.ajax
    ({
        url:'fetchexpire',
        method:'get',
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`<strong style="color: black;">Total Expired Products :&nbsp;${res.total} </strong>`);
            $('#reportmodal').modal('show');
        }
    
    })
})

//<--------------------------Customer Account Report-------------------------->

function getcustomers()
{
    $.ajax({
        url:'loadcust_acc_id',
        method:'get',
        success:function(res)
        {
            $('#cust_acc_id').html(res);
        }
    })
}

//get Customer Account Report
$('#print_cust_acc_report').on('click',function(e){
    e.preventDefault();
    var customer=null;
    var customer_name='All Students';
    var route_url='fetchcustaccount';
    var from=$('#cust_acc_dtp_from').val();
    var to=$('#cust_acc_dtp_to').val();
    if($("#sngl_cust:checked").val()) {
        route_url='fetchsinglecustaccount';
        customer=$('#cust_acc_id').val();
        customer_name=$("#cust_acc_id option:selected").text();
	}else  if($("#all_cust:checked").val()){
        customer=null;
    }
    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            customer:customer,
            from:from,
            to:to,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Student : &nbsp;${customer_name}</strong>`);
            if(customer)
            {
                $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
                $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            }
            else{
                $('#rpt_from').html("");
                $('#rpt_to').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);

            $('#reportmodal').modal('show');
        }
    
    })
})



//<------------------------------Supplier Account Report----------------------------->

//get supplier Account Report
$('#print_supp_acc_report').on('click',function(e){
    e.preventDefault();
    var supplier=null;
    var supplier_name='All Suppliers';
    var route_url='fetchsuppaccount';
    var from=$('#supp_acc_dtp_from').val();
    var to=$('#supp_acc_dtp_to').val();
    if($("#sngl_supp:checked").val()) {
        route_url='fetchsinglesuppaccount';
        supplier=$('#supp_acc_id').val();
        supplier_name=$("#supp_acc_id option:selected").text();
	}else{
        supplier=null;
        from="";
        to="";
    }
    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            supplier_id:supplier,
            from:from,
            to:to,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Supplier : &nbsp;${supplier_name}</strong>`);
            if(supplier!=null)
            {
                $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
                $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            }
            else{
                $('#rpt_from').html("");
                $('#rpt_to').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    
    })
})


// <-----------------------Employee Account report------------------------>

//get supplier Account Report
$('#print_emp_acc_report').on('click',function(e){
    e.preventDefault();
    var employee=null;
    var employee_name='All Employees';
    var route_url='fetchempaccount';
    var from=$('#emp_acc_dtp_from').val();
    var to=$('#emp_acc_dtp_to').val();
    if($("#sngl_emp:checked").val()) {
        route_url='fetchsingleempaccount';
        employee=$('#emp_acc_id').val();
        employee_name=$("#emp_acc_id option:selected").text();
	}else{
        employee=null;
        from="";
        to="";
    }
    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            emp_id:employee,
            from:from,
            to:to,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Employee : &nbsp;${employee_name}</strong>`);
            if(employee!=null)
            {
                $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
                $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            }
            else{
                $('#rpt_from').html("");
                $('#rpt_to').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    
    })
})

// <---------------------------------All User Sales----------------------------->


$('#print_all_user_sale_report').on('click',function(e){

    e.preventDefault();
    route_url="fetchsales";
    var from=$('#sale_dtp_from').val();
    var to=$('#sale_dtp_to').val();
    var category=$('#category').val();
    var product=$('#product').val();
    if($("#sale_detail:checked").val()) 
    {
        route_url='fetchsaledetails';
	}

    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            from:from,
            to:to,
            category:category,
            product:product,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html('<strong style="color: black; font-size: 21px;">User : All Users</strong>');
            $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    })
})
            
// <----------------------Single User sale------------------------> 
            
            
$('#print_sngl_user_sale_report').on('click',function(e){

    e.preventDefault();
    route_url="fetchsinglesales";
    var from=$('#single_sale_dtp_from').val();
    var to=$('#single_sale_dtp_to').val();
    var user=$("#single_sale_user_id").val();
    var category=$("#single_category").val();
    var product=$("#single_product").val();
    var user_name=$("#single_sale_user_id option:selected").text();

    if($("#single_sale_detail:checked").val()) 
    {
        route_url='fetchsinglesaledetails';
	}

    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            from:from,
            to:to,
            user:user,
            category:category,
            product:product,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">User : &nbsp;${user_name}</strong>`);
            $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    })
})


//  <---------------------------Sale return report--------------------------->

$('#sale_return_report').on('click',function(e){

    e.preventDefault();
    route_url="fetchsalereturn";
    var from=$('#sl_rtn_from').val();
    var to=$('#sl_rtn_to').val();
    var product=null;
    var prod_name=$("#sale_rtn_prods option:selected").text();
    
    if($("#dt_prd_sl_rtn:checked").val()) 
    {
        route_url='fetchprodsalereturn';
        product=$("#sale_rtn_prods").val();
	}

    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            from:from,
            to:to,
            product:product,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            if(product)
            {
                $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Product : &nbsp;${prod_name}</strong>`);
            }else{
                $('#rpt_param').html("");
            }
            $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    })
})


// <---------------------------Profit Loss Report-------------------------------->

//load data
function loadprofitloss()
{
    var dtp_from=$('#pft_lss_from').val();
    var dtp_to=$('#pft_lss_to').val();
    var route_url="fetchprofitloss";
    $.ajax({
        url:route_url,
        method:'post',
        data:{
            from:dtp_from,
            to:dtp_to,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            let expenses=res.expenses?parseInt(res.expenses):0;
            let profit=res.profit?parseInt(res.profit):0;
            let net_profit=profit-expenses
            if(res.profit)
            {
                $('#sale_profit').html(res.profit);
            }else{
                $('#sale_profit').html(0);
            }
            if(res.expenses)
            {
                $('#total_expenses').html(res.expenses);
            }else{$('#total_expenses').html(0);}
            if(net_profit)
            {
                $('#net_profit').html(net_profit);
            }else{$('#net_profit').html(0);}
        }
    })
}

//show report
$('#profit_loss_report').on('click',function(){

    var from=$('#pft_lss_from').val();
    var to=$('#pft_lss_to').val();
    var report_body=`<hr style="height:1px;background: black;">
    <div class="mx-4" style="color:black;">
        <h4 class="mb-1"><b> Sale Profit</b></h4>
        <h5 class="mb-2" id="sale_profit">${$('#sale_profit').text()}</h5>
        <h4 class="mb-1"><b> Total Expenses</b></h4>
        <h5 class="mb-2" id="total_expenses">${$('#total_expenses').text()}</h5>
        <h3 class="mb-1"><b> Net Profit</b></h4>
        <h4 class="mb-2 font-weight-bold" id="net_profit">${$('#net_profit').text()}</h5>
    </div>
    <hr style="height: 1px;background: black;">`;
    $('#rpt_name').html("Profit / Loss Report");
    $('#rpt_from').html(`<strong style="color:black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
    $('#rpt_to').html(`<strong style="color:black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
    $('#rpt_body').html(report_body);
    $('#reportmodal').modal('show');

})
// <-----------------------------Cheque List----------------------------->

$('#chq_list_rpt_btn').on('click',function(e){

    e.preventDefault();
    route_url="fetchcheques";
    var from=$('#chq_from').val();
    var to=$('#chq_to').val();
    var status=$("#cheque_status").val();
    var status_name=$("#cheque_status option:selected").text();
    
    if($("#chq_supplier:checked").val()) 
    {
        route_url='fetchsuppliercheques';
	}
    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            from:from,
            to:to,
            status:status,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Status : &nbsp;${status_name}</strong>`);
            $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    })
})

// <-------------------------------Expence List Report--------------------------------->

$('#print_exp_report').on('click',function(e){

    e.preventDefault();
    route_url="fetchexpense";
    var from=$('#exp_from').val();
    var to=$('#exp_to').val();
    var cat=null;
    var cat_name=$("#exp_cat option:selected").text();
    
    if($("#cat_exp:checked").val()) 
    {
        route_url='fetchcatexpense';
        cat=$("#exp_cat").val();
	}

    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            from:from,
            to:to,
            cat_id:cat,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            if(cat)
            {
                $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Category : &nbsp;${cat_name}</strong>`);
            }else{
                $('#rpt_param').html("");
            }
            $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    })
})

// <--------------------------Bussiness Capital------------------------------>

$('#b_capital').on('click',function(e){

    e.preventDefault();
    route_url="fetchcapital";
    $.ajax
    ({
        url:route_url,
        method:'get',
        success:function(res)
        {
            $('#rpt_body').html(res);
            $('#rpt_name').html("Business Capital");
            $('#reportmodal').modal('show');
        }
    })
})

//<----------------------------Customer receivables--------------------------->
//<----------------------------Customer payables--------------------------->
// <----------------------------Supplier Payables---------------------------->

$('#print_supp_pay').on('click',function(e){

    e.preventDefault();
    route_url="fetchsupplierpayable";
    var supp=null;
    var supp_name=$("#supp_pay option:selected").text();
    
    if($("#sngl_supp_pay:checked").val()) 
    {
        route_url='singlesupplierpayable';
        supp=$("#supp_pay").val();
	}

    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            supp_id:supp,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            if(supp)
            {
                $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Supplier : &nbsp;${supp_name}</strong>`);
            }else{
                $('#rpt_param').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            if (route_url === 'fetchsupplierpayable' )
            {
                $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%;">${res.rpt_footer}</strong>
            `);
            }else
            {
                $('#rpt_footer').html("");
            }
            $('#reportmodal').modal('show');
        }
    })
})

//<----------------------------- Customer Balance---------------------------->


//show purchase invoice information
$(document).on('click','.viewPurchaseInvoice',function(){
    const invoice=$(this).attr('id');
    $.ajax({
        url:'getPurchaseList/'+invoice,
        method:'get',
        success:(res)=>{
            $('#purchse_detail_view').html(res)
            $('#purchase_detail_modal').modal('show')
        }
    })
})
$('#print_daybook_report').on('click', function(e) {
    e.preventDefault();

    var date = $('#date').val();

    $.ajax({
        url: 'daybookdetail',
        method: 'get',
        data: {
            date: date,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {
            $('#reportmodal').modal('show');
            $('#rpt_body').html(res.output);
            $('#rpt_name').html("Day Book");
        }
    })
})
// get transporter account reprt 
$('#print_transporter_acc_report').on('click',function(e){
    e.preventDefault();
    var transporter=null;
    var trans_name='All Transporter';
    var route_url='fetchtransporteraccount';
    var from=$('#transporter_acc_dtp_from').val();
    var to=$('#transporter_acc_dtp_to').val();
    if($("#sngl_transporter:checked").val()) {
        route_url='fetchsingletransporteraccount';
        transporter=$('#transporter_acc_id').val();
        trans_name=$("#transporter_acc_id option:selected").text();
	}else{
        transporter=null;
        from="";
        to="";
    }
    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            transporter_id:transporter,
            from:from,
            to:to,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Transporter : &nbsp;${trans_name}</strong>`);
            if(transporter!=null)
            {
                $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
                $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            }
            else{
                $('#rpt_from').html("");
                $('#rpt_to').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    
    })
})
// get labour account reprt 
$('#print_labour_acc_report').on('click',function(e){
    e.preventDefault();
    var labour=null;
    var labour_name='All Labour';
    var route_url='fetchlabouraccount';
    var from=$('#labour_acc_dtp_from').val();
    var to=$('#labour_acc_dtp_to').val();
    if($("#sngl_labour:checked").val()) {
        route_url='fetchsinglelabouraccount';
        labour=$('#labour_acc_id').val();
        labour_name=$("#labour_acc_id option:selected").text();
	}else{
        labour=null;
        from="";
        to="";
    }
    $.ajax
    ({
        url:route_url,
        method:'post',
        data:
        {
            labour_id:labour,
            from:from,
            to:to,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            $('#rpt_body').html(res.output);
            $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">Labour : &nbsp;${labour_name}</strong>`);
            if(labour!=null)
            {
                $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
                $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
            }
            else{
                $('#rpt_from').html("");
                $('#rpt_to').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`
            <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
            <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
            `);
            $('#reportmodal').modal('show');
        }
    
    })
})


