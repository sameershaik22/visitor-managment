<!DOCTYPE html>
<html>
<head>
    <title>Visitor Management System in Laravel</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}" />
</head>
<body>

    @guest
        @yield('content')
    @else
        <link rel="stylesheet" href="{{asset('css/dashboard.css')}}">
        <link rel="stylesheet" href="{{asset('css/dataTables.bootstrap5.min.css')}}">

        <script src="{{asset('js/jquery.js')}}"></script>
        <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('js/dataTables.bootstrap5.min.js')}}"></script>

        <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
            <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Webalesson</a>
            <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar-nav">
                <div class="nav-item text-nowrap">
                    <a class="nav-link px-3" href="#">Welcome, {{ Auth::user()->email }}</a>
                </div>
            </div>
        </header>

        <div class="container-fluid">
            <div class="row">
                <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                    <div class="position-sticky pt-3">
                        <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted">Dashboard</h6>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::segment(1) == 'profile' ? 'active' : '' }}" href="/profile">Profile</a>
                            </li>
                            @if(Auth::user()->type == 'Admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::segment(1) == 'sub_user' ? 'active' : '' }}" href="/sub_user">Sub User</a>
                            </li>
                            @endif
                        </ul>

                        <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted">Analytics</h6>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::segment(1) == 'dashboard' ? 'active' : '' }}" href="/dashboard">Dashboard</a>
                            </li>
                        </ul>

                        <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted">Actions</h6>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::segment(1) == 'visitor' ? 'active' : '' }}" href="/visitor">Visitor</a>
                            </li>
                            @if(Auth::user()->type == 'Admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::segment(1) == 'department' ? 'active' : '' }}" href="/department">Department</a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                            </li>
                        </ul>
                    </div>
                </nav>
                
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">@yield('title')</h1>
                    </div>
                    
                    @yield('content')
                    
                    <!-- Dashboard Stats Section -->
                    @if(Request::segment(1) == 'dashboard')
                    <div class="row">
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-primary text-white h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Total Today Visitors</h5>
                                    <h2 class="card-text">@yield('today_visitors', '0')</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-success text-white h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Total Veterinary Visitor</h5>
                                    <h2 class="card-text">@yield('veterinary_visitors', '0')</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-info text-white h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Total Last 7 Days Visitor</h5>
                                    <h2 class="card-text">@yield('weekly_visitors', '0')</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-warning text-dark h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Total Visitors Till Day</h5>
                                    <h2 class="card-text">@yield('total_visitors', '0')</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </main>
            </div>
        </div>    
    @endguest

    <script src="{{ asset('js/bootstrap.js') }}"></script>
</body>
</html>