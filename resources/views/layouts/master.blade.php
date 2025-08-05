<?php
use Illuminate\Support\Facades\Auth;
use App\Models\User;

if (Auth::check()) {
    $id = Auth::user()->id;
    $pass = User::findOrFail($id); 
    session()->flash('salereturncart', []);
    session()->flash('invoicereturncart', []);
    session()->flash('purchasecart', []);
    session()->flash('purchasereturncart', []);
    session()->flash('invoicepreturncart', []);
    session()->flash('cart', []);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials._head')
</head>
<body style="background-color: #f1f3f5">
    <div class="wrapper" style="background-color: #f1f3f5">

        @include('layouts.partials._header')
        @include('layouts.partials._sidebar')

        <div class="main-panel">
            @yield('content')

            @include('layouts.partials._footer')
        </div>

        @include('layouts.partials._custom')
        @include('layouts.partials._modals')
    </div>
    @include('layouts.partials._footer-script')
</body>
</html>
