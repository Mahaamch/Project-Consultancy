@extends('layouts.master')
@section('content')

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Print Barcode</h4>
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
                    <a href="{{route('barcodes.showbarcode')}}">Print Barcode</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-8">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <center id="myDiv"
                                    style="width: 2in; height: 1in; text-align: center; display: flex; justify-content: center; align-items: center; margin: auto 0.5in;">
                                    <div
                                        style="display: flex; flex-direction: column; justify-content: center; align-items: center; margin-top:10px;">
                                        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($barcode->UPC_EAN, 'C39') }}"
                                            style="width:120px;height:50px" alt="Barcode">
                                        <span>{{$barcode->UPC_EAN}}</span>
                                        <span style="font-size: 12px;">{{$barcode->product_name}} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 12px;">PKR {{$barcode->fretailprice}}</span></span>
                                    </div>
                                </center>
                            </div>
                            <div class="col-md-4">
                            <button class="btn btn-success mt-3" onclick="printDiv()"><i class="fa fa-print"
                                        aria-hidden="true"></i> Print</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function printDiv() {
    const printWidth = 2 * 96; // 2 inches * 96 DPI
    const printHeight = 1 * 96; // 1 inch * 96 DPI
    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin: 0;
    }
    #myDiv {
      width: ${printWidth}px;
      height: ${printHeight}px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
  `;
    const printContents = document.getElementById("myDiv").outerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    window.print();

    document.body.innerHTML = originalContents;
    document.head.removeChild(printStyleElement);
}
</script>
@endsection
@section('Scripts')
@endsection