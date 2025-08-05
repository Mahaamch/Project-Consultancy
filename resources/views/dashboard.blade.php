<?php
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\TblUniFeatures;
use App\Models\TblCandidate;
use App\Models\User;
use App\Models\TblUniversity;
use App\Models\TblProcessApplication;

$customer =TblUniFeatures::where('uni_status','=','Y')->count();
$product = TblCandidate::where('cand_status','=','Y')->count();
$sale = User::where('user_status','=','Y')->count();
$pending = TblProcessApplication::where('process_status','=','In Progress')->count();
$rejected = TblProcessApplication::where('process_status','=','Rejected')->count();
$completed = TblProcessApplication::where('process_status','=','Completed')->count();
$applications = TblProcessApplication::count();
$purchase =TblUniversity::where('uni_status','=','Y')->count();
use Carbon\Carbon;

//Sale Graph
$current_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->month)->count();

$before_1_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(1))->count();
$before_2_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(2))->count();
$before_3_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(3))->count();
$before_4_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(4))->count();
$before_5_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(5))->count();
$before_6_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(6))->count();
$before_7_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(7))->count();
$before_8_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(8))->count();
$before_9_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(9))->count();
$before_10_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(10))->count();
$before_11_month_sale = TblUniFeatures::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(11))->count(); 

 $salescount = array($current_month_sale, $before_1_month_sale, $before_2_month_sale, $before_3_month_sale,
$before_4_month_sale, $before_5_month_sale, $before_6_month_sale, $before_7_month_sale, $before_8_month_sale,
$before_9_month_sale, $before_10_month_sale, $before_11_month_sale);
//--------------------------------------------------------------------------------------------------
//Purchase Graph query
$current_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->month)->count();

$before_1_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(1))->count();
$before_2_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(2))->count();
$before_3_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(3))->count();
$before_4_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(4))->count();
$before_5_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(5))->count();
$before_6_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(6))->count();
$before_7_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(7))->count();
$before_8_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(8))->count();
$before_9_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(9))->count();
$before_10_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(10))->count();
$before_11_month_purchase = TblCandidate::whereYear('created_at',Carbon::now()->year)
->whereMonth('created_at',Carbon::now()->subMonth(11))->count();

$purchasecounts = array($current_month_purchase, $before_1_month_purchase, $before_2_month_purchase, $before_3_month_purchase,
$before_4_month_purchase, $before_5_month_purchase, $before_6_month_purchase, $before_7_month_purchase, $before_8_month_purchase,
$before_9_month_purchase, $before_10_month_purchase, $before_11_month_purchase);

?>
@extends('layouts.master')
@section('content')
<?php
 $months = array();
 $count = 0;
 while($count <= 11)
 {
   $months[] = date('M Y', strtotime("-".$count."month"));
   $count++;
 }
$dataPoints = array(
	array("label"=> $months[11], "y"=> $salescount[11]),
	array("label"=> $months[10], "y"=> $salescount[10]),
	array("label"=> $months[9], "y"=> $salescount[9]),
	array("label"=> $months[8], "y"=> $salescount[8]),
	array("label"=> $months[7], "y"=> $salescount[7]),
	array("label"=> $months[6], "y"=> $salescount[6]),
	array("label"=> $months[5], "y"=> $salescount[5]),
	array("label"=> $months[4], "y"=> $salescount[4]),
	array("label"=> $months[3], "y"=> $salescount[3]),
	array("label"=> $months[2], "y"=> $salescount[2]),
	array("label"=> $months[1], "y"=> $salescount[1]),
	array("label"=> $months[0], "y"=> $salescount[0])
);
	
?>
<?php
/* echo $current_month = date('M Y', strtotime("-0 month"));
echo $current_month = date('M Y', strtotime("-1 month")); */
$months1 = array();
$count1 = 0;
while($count1 <= 11)
{
  $months1[] = date('M Y', strtotime("-".$count1."month"));
  $count1++;
}
/*  echo "<pre>"; print_r($purchasecounts); die; */
$dataPoints1 = array(
	array("y" => $purchasecounts[11], "label" => $months1[11]),
	array("y" => $purchasecounts[10], "label" => $months1[10]),
	array("y" => $purchasecounts[9], "label" => $months1[9]),
	array("y" => $purchasecounts[8], "label" => $months1[8]),
	array("y" => $purchasecounts[7], "label" => $months1[7]),
	array("y" => $purchasecounts[6], "label" => $months1[6]),
	array("y" => $purchasecounts[5], "label" => $months1[5]),
	array("y" => $purchasecounts[4], "label" => $months1[4]),
	array("y" => $purchasecounts[3], "label" => $months1[3]),
	array("y" => $purchasecounts[2], "label" => $months1[2]),
	array("y" => $purchasecounts[1], "label" => $months1[1]),
	array("y" => $purchasecounts[0], "label" => $months1[0]),
);
 
?>
<script>
window.onload = function() {

    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: {
            text: ""
        },
        axisX: {
            crosshair: {
                enabled: true,
                snapToDataPoint: true
            }
        },
        axisY: {
            title: "Degree Programs",
            includeZero: true,
            crosshair: {
                enabled: true,
                snapToDataPoint: true
            }
        },
        toolTip: {
            enabled: false
        },
        data: [{
            type: "column",
            dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
        }]
    });
    chart.render();
    var chart1 = new CanvasJS.Chart("chartContainer1", {
        animationEnabled: true,
        exportEnabled: true,
        theme: "light2", // "light1", "light2", "dark1", "dark2"
        title: {
            text: ""
        },
        axisY: {
            includeZero: true
        },
        data: [{
            type: "area", //change type to bar, line, area, pie, etc
            //indexLabel: "{y}", //Shows y value on all Data Points
            indexLabelFontColor: "#5A5757",
            indexLabelPlacement: "outside",
            dataPoints: <?php echo json_encode($dataPoints1, JSON_NUMERIC_CHECK); ?>
        }]
    });
    chart1.render();
}
</script>

<div class="content" style="background-color: #00BFFF;">
    <div class="panel-header">
        <div class="page-inner py-4 px-3">
            <div class="d-flex align-items-center justify-content-between flex-column flex-md-row">
                <div class="d-flex align-items-center">
                    <i class="fa fa-tachometer-alt me-2" style="font-size: 26px; color: #ffffff;"></i>
                    <h2 class="fw-bold mb-0 ml-1" style="color: #ffffff; font-family: 'Segoe UI', sans-serif;">Dashboard
                    </h2>
                </div>
                <!-- Optional: Add a welcome message or small icon buttons on the right -->
                <div class="mt-3 mt-md-0">
                    <span style="color: #ffffff; font-weight: 500;">Welcome Back!</span>
                </div>
            </div>
        </div>

    </div>
    @if(Auth::user()->role=='Admin' || Auth::user()->role=='Super Admin')
    <div class="page-inner mt--3">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/unifeatureslist" class="stat-card bg-gradient-primary d-block text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Degree Programs</div>
                    <div class="number">{{$customer}}</div>
                    <div class="icon-circle">
                        <i class="flaticon-interface-6" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/indexstudent" class="stat-card bg-gradient-info d-block text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Candidate</div>
                    <div class="number">{{$product}}</div>
                    <div class="icon-circle">
                        <i class="flaticon-users" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/users" class="stat-card bg-gradient-success d-block  text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Users</div>
                    <div class="number">{{$sale}}</div>
                    <div class="icon-circle">
                        <i class="flaticon-users" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/list" class="stat-card bg-gradient-secondary d-block  text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Institutes</div>
                    <div class="number">{{$purchase}}</div>
                    <div class="icon-circle">
                        <i class="fas fa-university" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/applicationstudent"
                    class="stat-card bg-gradient-danger d-block  text-decoration-none bg-color" style="color: #000000">
                    <div class="label">Pending</div>
                    <div class="number" id="pending_count">{{$pending}}</div>
                    <div class="icon-circle">
                        <i class="bi bi-exclamation-circle" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/processlist" class="stat-card bg-gradient-warning d-block  text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Rejected</div>
                    <div class="number" id="documents_ready_count">{{$rejected}}</div>
                    <div class="icon-circle">
                        <i class="bi bi-folder-check" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/applicationstudent"
                    class="stat-card bg-gradient-orangepeach d-block  text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Application</div>
                    <div class="number" id="application_submitted_count">{{$applications}}</div>
                    <div class="icon-circle">
                        <i class="bi bi-envelope-check" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <a href="/processlist" class="stat-card bg-gradient-ocean d-block  text-decoration-none bg-color"
                    style="color: #000000">
                    <div class="label">Visa Approved</div>
                    <div class="number" id="visa_approved_count">{{$completed}}</div>
                    <div class="icon-circle">
                        <i class="bi bi-patch-check-fill" style="font-size: 22px;"></i>
                    </div>
                </a>
            </div>
        </div>


        <!-- Include Font Awesome if not already -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

        <div class="row mt-1">
            <div class="col-md-12">
                <div class="card shadow-lg feature-card" style="border: none; border-radius: 18px; overflow: hidden;">
                    <!-- Gradient Header -->
                    <div class="card-header text-white"
                        style="padding: 18px 24px; background: linear-gradient(135deg, #00BFFF , #007acc);">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-star me-3" style="font-size: 24px; color: #fff;"></i>
                            <h4 class="card-title mb-0" style="font-weight: 600; font-family: 'Segoe UI', sans-serif;">
                                Institute Features List
                            </h4>
                        </div>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body p-4" style="background-color: #f1f4ff;">
                        <div class="table-responsive scroll-container" id="show_all_features"
                            style="min-height: 120px;">
                            <!-- Stylish Loading -->
                            <div class="d-flex justify-content-center align-items-center" style="height: 100px;">
                                <div class="spinner-border text-primary" role="status"
                                    style="width: 2.5rem; height: 2.5rem;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- working -->
        <!-- Include Boxicons CDN if not already -->
        <div class="row mt--3">
            <div class="col-md-6">
                <div class="card followup-card">
                    <div class="card-header">
                        <i class='bx bxs-id-card followup-icon'></i>
                        <h5 class="followup-title" style="color: #000000"><b>Lead Follow-ups</b></h5>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs followup-tabs" id="leadTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="today-tab" data-bs-toggle="tab"
                                    data-bs-target="#lead_today" type="button" role="tab" aria-controls="lead_today"
                                    aria-selected="true">Today</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="due-tab" data-bs-toggle="tab" data-bs-target="#lead_due"
                                    type="button" role="tab" aria-controls="lead_due" aria-selected="false">Due</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="upcomming-tab" data-bs-toggle="tab"
                                    data-bs-target="#lead_upcomming" type="button" role="tab"
                                    aria-controls="lead_upcomming" aria-selected="false">Upcoming</button>
                            </li>
                        </ul>
                        <div class="tab-content mt-3" id="myTabContent">
                            <div class="tab-pane fade show active" id="lead_today" role="tabpanel"
                                aria-labelledby="today-tab">
                                <div class="text-center p-4 empty-msg">No follow-ups for today!</div>
                            </div>
                            <div class="tab-pane fade" id="lead_due" role="tabpanel" aria-labelledby="due-tab">
                                <div class="text-center p-4 empty-msg">No due follow-ups!</div>
                            </div>
                            <div class="tab-pane fade" id="lead_upcomming" role="tabpanel"
                                aria-labelledby="upcomming-tab">
                                <div class="text-center p-4 empty-msg">No upcoming follow-ups!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card followup-card">
                    <div class="card-header">
                        <i class='bx bxs-id-card followup-icon'></i>
                        <h5 class="followup-title" style="color: #000000"><b>Student Follow-ups</b></h5>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs followup-tabs" id="stuTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="stu-today-tab" data-bs-toggle="tab"
                                    data-bs-target="#stu_today" type="button" role="tab" aria-controls="stu_today"
                                    aria-selected="true">Today</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="stu-due-tab" data-bs-toggle="tab" data-bs-target="#stu_due"
                                    type="button" role="tab" aria-controls="stu_due" aria-selected="false">Due</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="stu-upcomming-tab" data-bs-toggle="tab"
                                    data-bs-target="#stu_upcomming" type="button" role="tab"
                                    aria-controls="stu_upcomming" aria-selected="false">Upcoming</button>
                            </li>
                        </ul>
                        <div class="tab-content mt-3" id="stuTabContent">
                            <div class="tab-pane fade show active" id="stu_today" role="tabpanel"
                                aria-labelledby="stu-today-tab">
                                <div class="text-center p-4 empty-msg">No follow-ups for today!</div>
                            </div>
                            <div class="tab-pane fade" id="stu_due" role="tabpanel" aria-labelledby="stu-due-tab">
                                <div class="text-center p-4 empty-msg">No due follow-ups!</div>
                            </div>
                            <div class="tab-pane fade" id="stu_upcomming" role="tabpanel"
                                aria-labelledby="stu-upcomming-tab">
                                <div class="text-center p-4 empty-msg">No upcoming follow-ups!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--graphs  -->
        <div class="row mt-1" style="color:black;">
            <div class="col-12 col-md-6 mb-3">
                <div class="card1">
                    <div class="card-body">
                        <center>
                            <h3 class="" style="color: #000000">Degree Programs</h3>
                        </center>
                        <div id="chartContainer"></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <div class="card1">
                    <div class="card-body">
                        <center>
                            <h3 class="" style="color: #000000">Student Intake</h3>
                        </center>
                        <div id="chartContainer1"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@endsection
@section('Scripts')
<script>
Circles.create({
    id: 'circles-1',
    radius: 45,
    value: 60,
    maxValue: 100,
    width: 7,
    text: 5,
    colors: ['#f1f1f1', '#FF9E27'],
    duration: 400,
    wrpClass: 'circles-wrp',
    textClass: 'circles-text',
    styleWrapper: true,
    styleText: true
})

Circles.create({
    id: 'circles-2',
    radius: 45,
    value: 70,
    maxValue: 100,
    width: 7,
    text: 36,
    colors: ['#f1f1f1', '#2BB930'],
    duration: 400,
    wrpClass: 'circles-wrp',
    textClass: 'circles-text',
    styleWrapper: true,
    styleText: true
})

Circles.create({
    id: 'circles-3',
    radius: 45,
    value: 40,
    maxValue: 100,
    width: 7,
    text: 12,
    colors: ['#f1f1f1', '#F25961'],
    duration: 400,
    wrpClass: 'circles-wrp',
    textClass: 'circles-text',
    styleWrapper: true,
    styleText: true
})

var totalIncomeChart = document.getElementById('totalIncomeChart').getContext('2d');

var mytotalIncomeChart = new Chart(totalIncomeChart, {
    type: 'bar',
    data: {
        labels: ["S", "M", "T", "W", "T", "F", "S", "S", "M", "T"],
        datasets: [{
            label: "Total Income",
            backgroundColor: '#ff9e27',
            borderColor: 'rgb(23, 125, 255)',
            data: [6, 4, 9, 5, 4, 6, 4, 3, 8, 10],
        }],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
            display: false,
        },
        scales: {
            yAxes: [{
                ticks: {
                    display: false //this will remove only the label
                    title: "Degree Programs",
                },
                gridLines: {
                    drawBorder: false,
                    display: false
                }
            }],
            xAxes: [{
                gridLines: {
                    drawBorder: false,
                    display: false
                }
            }]
        },
    }
});

$('#lineChart').sparkline([105, 103, 123, 100, 95, 105, 115], {
    type: 'line',
    height: '70',
    width: '100%',
    lineWidth: '2',
    lineColor: '#000',
    fillColor: 'rgba(255, 165, 52, .14)'
});
</script>
<script>
function updateDateTime() {
    const now = new Date();
    const date = now.toLocaleDateString('en-PK', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    const time = now.toLocaleTimeString('en-PK');

    document.getElementById('pk-date').innerText = date;
    document.getElementById('pk-time').innerText = time;
}

setInterval(updateDateTime, 1000);
updateDateTime();


// Call once immediately
updatePakistanDateTime();

// Update every second
setInterval(updatePakistanDateTime, 1000);
</script>
<script>
fetchallfeaturesdashboard();

function fetchallfeaturesdashboard() {
    $.ajax({
        url: "{{route('fetchallfeaturesdashboard')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_features').html(res);
        }
    })
}
</script>
<style>
.time-date-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #f3e9ff, #e0cfff);
    padding: 20px 30px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
    font-family: 'Segoe UI', sans-serif;
}

.time-date-container:hover {
    transform: scale(1.02);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
}

.date-section,
.time-section {
    display: flex;
    align-items: center;
    font-size: 1.2rem;
    font-weight: 600;
    color: #00BFFF;
    gap: 10px;
}

.scroll-container {
    max-height: 220px;
    /* Adjust according to your row height */
    overflow-y: auto;
}

.scroll-container::-webkit-scrollbar {
    width: 6px;
}

.scroll-container::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 4px;
}

#show_all_features {
    max-height: 220px;
    overflow-y: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px;
    background-color: #ffffff;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease-in-out;
}

.feature-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    transition: 0.3s ease;
}

.bg-gradient {
    background: linear-gradient(90deg, #1cb5e0 0%, #000851 100%);
}

.icon-circle {
    background-color: #ffffff;
    border-radius: 50%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}


.stat-card {
    background-color: #ffffff;
    color: #000;
    border-radius: 14px;
    padding: 15px 20px;
    position: relative;
    overflow: hidden;
    height: 110px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-decoration: none !important;
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
}

.stat-card .label {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 4px;
    color: #333;
}

.stat-card .number {
    font-size: 22px;
    font-weight: bold;
    color: #111;
}

.stat-card .icon-circle {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

/* Icon Style */
.stat-card .icon-circle i {
    font-size: 20px;
    color: #ffffff;
}

/* Gradient Circle Backgrounds (only icon circle) */
.bg-gradient-primary .icon-circle {
    background-color: #0284C7;
}

.bg-gradient-info .icon-circle {
    background-color: #1D4ED8;
}

.bg-gradient-success .icon-circle {
    background-color: #059669;
}

.bg-gradient-secondary .icon-circle {
    background-color: #7C3AED;
}

.bg-gradient-danger .icon-circle {
    background-color: #DC2626;
}

.bg-gradient-warning .icon-circle {
    background-color: #D97706;
}

.bg-gradient-orangepeach .icon-circle {
    background-color: #F97316;
}

.bg-gradient-ocean .icon-circle {
    background-color: #0EA5E9;
}

.followup-card {
    border-radius: 22px;
    box-shadow: 0 10px 30px rgba(17, 17, 26, 0.1);
    transition: all 0.3s ease-in-out;
    background: #ffffff;
    border: none;
    overflow: hidden;
    height: 100%;
}

.followup-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 40px rgba(17, 17, 26, 0.2);
}

/* Card Header */
.followup-card .card-header {
    background: linear-gradient(to right, #00BFFF, #1E90FF);
    padding: 18px 25px;
    border: none;
    color: white;
    display: flex;
    align-items: center;
    gap: 14px;
    border-radius: 0;
}

/* Icon */
.followup-icon {
    font-size: 30px;
    color: #ffffff;
}

/* Title */
.followup-title {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 600;
    font-family: 'Segoe UI', sans-serif;
    color: #ffffff;
}

/* Tabs */
.followup-tabs .nav-link {
    font-weight: 600;
    color: #333;
    border: none;
    background: transparent;
    padding: 10px 18px;
    transition: all 0.3s ease-in-out;
}

.followup-tabs .nav-link:hover {
    background: #e0f3ff;
    color: #007acc;
    border-radius: 8px;
}

.followup-tabs .nav-link.active {
    color: #ffffff;
    background: #00BFFF;
    border-radius: 8px;
}

/* Tab content */
.tab-content {
    background-color: #f7f9ff;
    border-radius: 12px;
    padding: 15px;
}

/* Empty message */
.empty-msg {
    font-style: italic;
    color: #777;
    font-family: 'Segoe UI', sans-serif;
    font-weight: 500;
    font-size: 15px;
}


/* graphs */
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.card1 {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    background: linear-gradient(135deg, #ffffff, #ffffff);
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
}

.card-body {
    padding: 2rem;
}

h3 {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 700;
    color: #34495e;
    margin-bottom: 1rem;
    letter-spacing: 1px;
    text-transform: uppercase;
}

#chartContainer,
#chartContainer1 {
    border-radius: 12px;
    background: white;
    box-shadow: inset 0 0 15px rgba(0, 0, 0, 0.05);
    padding: 15px;
    width: 100%;
    height: 370px;
}

@media (max-width: 768px) {

    #chartContainer,
    #chartContainer1 {
        height: 280px;
    }
}

@media (max-width: 480px) {

    #chartContainer,
    #chartContainer1 {
        height: 200px;
    }
}
</style>

@endsection