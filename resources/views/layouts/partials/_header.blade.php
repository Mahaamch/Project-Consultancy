@php
use Illuminate\Support\Facades\Auth;
use App\Models\User;

$user = Auth::check() ? Auth::user() : null;
@endphp

<div class="main-header">
    <!-- Logo Header -->
    <div class="logo-header" data-background-color="blue">

        <a href="{{route('dashboard')}}" class="logo">
            <img src="{{asset('assets/img/logo.png')}}" height="60px" width="150px" alt="navbar brand"
                class="navbar-brand">
        </a>
        <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse"
            data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
                <i class="icon-menu"></i>
            </span>
        </button>
        <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
        <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
                <i class="icon-menu"></i>
            </button>
        </div>
    </div>
    <!-- End Logo Header -->

    <!-- Navbar Header -->
    <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">

        <div class="container-fluid">
            <!-- <div class="collapse" id="search-nav">
						<form class="navbar-left navbar-form nav-search mr-md-9 d-flex">
							<div class="input-group">
								<div class="input-group-prepend">
									<button type="submit" class="btn btn-search pr-1">
										<i class="fa fa-search search-icon"></i>
									</button>
								</div>
								<input type="text" placeholder="Search ..." class="form-control">	
							</div>
						</form>
					</div> -->
            <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                <li class="nav-item toggle-nav-search hidden-caret">
                    <a class="nav-link" data-toggle="collapse" href="#search-nav" role="button" aria-expanded="false"
                        aria-controls="search-nav">
                        <i class="fa fa-search"></i>
                    </a>
                </li>
                <!-- <li class="nav-item dropdown hidden-caret">
                    <a class="nav-link dropdown-toggle pos-reg"  role="button"
                        href="{{route('pointofsale')}}">
                       <span class="h5 font-weight-bold">POS</span> &nbsp;<i class="fa fa-shopping-cart" aria-hidden="true"></i>
                    </a>
                </li> -->
                <!--  <li class="nav-item dropdown hidden-caret">
                    <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fas fa-layer-group"></i>
                    </a>
                    <div class="dropdown-menu quick-actions quick-actions-info animated fadeIn">
                        <div class="quick-actions-header">
                            <span class="title mb-1">Quick Actions</span>
                            <span class="subtitle op-8">Shortcuts</span>
                        </div>
                        <div class="quick-actions-scroll scrollbar-outer">
                            <div class="quick-actions-items">
                                <div class="row m-0">
                                    <a class="col-6 col-md-4 p-0" href="{{route('expensecategories')}}">
                                        <div class="quick-actions-item">
                                            <i class="fas fa-list"></i>
                                            <span class="text">Expense Categories</span>
                                        </div>
                                    </a>
                                    <a class="col-6 col-md-4 p-0" href="{{route('expenses')}}">
                                        <div class="quick-actions-item">
                                            <i class="flaticon-interface-1"></i>
                                            <span class="text">Expenses</span>
                                        </div>
                                    </a>
                                    <a class="col-6 col-md-4 p-0" href="{{route('companies')}}">
                                        <div class="quick-actions-item">
                                            <i class="fas fa-building"></i>
                                            <span class="text">Companies</span>
                                        </div>
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </li> -->

                @if ($user)
                <li class="nav-item dropdown hidden-caret">
                    <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm">
                            <img src="{{ asset('userpictures/'.$user->pic) }}" alt="..."
                                class="avatar-img rounded-circle">
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-user animated fadeIn">
                        <div class="dropdown-user-scroll scrollbar-outer">
                            <li>
                                <div class="user-box">
                                    <div class="avatar-lg">
                                        <img src="{{ asset('userpictures/'.$user->pic) }}" alt="image profile"
                                            class="avatar-img rounded">
                                    </div>
                                    <div class="u-text">
                                        <h4 style="color:black;">{{ $user->name }}</h4>
                                        <p class="text-muted" style="color:black;">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('users.editprofile', Auth::user()->id) }}"
                                    style="color: black;">
                                    Edit Profile
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('passwords.edit', $pass->id) }}"
                                    style="color: black;">
                                    Change Password
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" style="cursor:pointer; color:black;">Logout</button>
                                </form>
                            </li>
                        </div>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                @endif

            </ul>
        </div>
    </nav>
    <!-- End Navbar -->
</div>