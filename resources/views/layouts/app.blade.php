<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ERP System') - AdminLTE</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- AdminLTE Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    
    <!-- Custom Treeview Styles -->
    <style>
    /* Custom treeview styles */
    .nav-sidebar .has-treeview > .nav-treeview {
        display: none;
        transition: all 0.3s ease-in-out;
    }
    
    .nav-sidebar .has-treeview.menu-open > .nav-treeview {
        display: block;
    }
    
    .nav-sidebar .has-treeview > a .right {
        transition: transform 0.3s ease-in-out;
    }
    
    .nav-sidebar .has-treeview.menu-open > a .right {
        transform: rotate(-90deg);
    }
    
    /* Fix icon visibility */
    .fas, .far, .fab {
        display: inline-block !important;
        font-style: normal !important;
        font-variant: normal !important;
        text-rendering: auto !important;
        -webkit-font-smoothing: antialiased !important;
        -moz-osx-font-smoothing: grayscale !important;
    }
    
    .btn .fas, .btn .far, .btn .fab {
        margin-right: 5px;
    }
    
    .nav-icon {
        width: 20px;
        text-align: center;
    }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTELogo" height="60" width="60">
    </div>

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <!-- Messages Dropdown Menu -->
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-comments"></i>
                    <span class="badge badge-danger navbar-badge">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <a href="#" class="dropdown-item">
                        <!-- Message Start -->
                        <div class="media">
                            <img src="{{ asset('dist/img/user1-128x128.jpg') }}" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                            <div class="media-body">
                                <h3 class="dropdown-item-title">
                                    Brad Diesel
                                    <span class="float-right text-sm text-danger">3 mins</span>
                                </h3>
                                <p class="text-sm">Call me whenever you can...</p>
                            </div>
                        </div>
                        <!-- Message End -->
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
                </div>
            </li>
            <!-- Notifications Dropdown Menu -->
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge">15</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-item dropdown-header">15 Notifications</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-envelope mr-2"></i> 4 new messages
                        <span class="float-right text-muted text-sm">3 mins</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
                </div>
            </li>
            <!-- Fullscreen -->
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
            <!-- User Account Menu -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="user-image img-circle elevation-2" alt="User Image">
                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <!-- User image -->
                    <li class="user-header bg-primary">
                        <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
                        <p>
                            {{ Auth::user()->name }}
                            <small>{{ Auth::user()->email }}</small>
                        </p>
                    </li>
                    <!-- Menu Body -->
                    <li class="user-body">
                        <div class="row">
                            <div class="col-4 text-center">
                                <a href="#">Followers</a>
                            </div>
                            <div class="col-4 text-center">
                                <a href="#">Sales</a>
                            </div>
                            <div class="col-4 text-center">
                                <a href="#">Friends</a>
                            </div>
                        </div>
                    </li>
                    <!-- Menu Footer-->
                    <li class="user-footer">
                        <a href="#" class="btn btn-default btn-flat">Profile</a>
                        <a href="{{ route('logout') }}" class="btn btn-default btn-flat float-right" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign out</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">ERP System</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block text-white">{{ Auth::user()->name }}</a>
                    <small class="text-white">{{ Auth::user()->roles->first()->name ?? 'User' }}</small>
                </div>
            </div>

            <!-- SidebarSearch Form -->
            <div class="form-inline">
                <div class="input-group" data-widget="sidebar-search">
                    <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    @if(Auth::user()->hasAnyPermission(['users.view', 'companies.view', 'categories.view', 'products.view', 'suppliers.view', 'customers.view']))
                    <li class="nav-item has-treeview @if(request()->is(['users*', 'companies*', 'categories*', 'products*', 'suppliers*', 'customers*'])) menu-open @endif">
                        <a href="#" class="nav-link @if(request()->is(['users*', 'companies*', 'categories*', 'products*', 'suppliers*', 'customers*'])) active @endif" onclick="toggleTreeview(event, this)">
                            <i class="nav-icon fas fa-th"></i>
                            <p>
                                Master Data
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if(Auth::user()->hasPermissionTo('users.view'))
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link @if(request()->is('users*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Users</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('companies.view'))
                            <li class="nav-item">
                                <a href="{{ route('companies.index') }}" class="nav-link @if(request()->is('companies*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Companies</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('categories.view'))
                            <li class="nav-item">
                                <a href="{{ route('categories.index') }}" class="nav-link @if(request()->is('categories*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Categories</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('products.view'))
                            <li class="nav-item">
                                <a href="{{ route('products.index') }}" class="nav-link @if(request()->is('products*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Products</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('suppliers.view'))
                            <li class="nav-item">
                                <a href="{{ route('suppliers.index') }}" class="nav-link @if(request()->is('suppliers*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Suppliers</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('customers.view'))
                            <li class="nav-item">
                                <a href="{{ route('customers.index') }}" class="nav-link @if(request()->is('customers*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Customers</p>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if(Auth::user()->hasPermissionTo('transactions.view'))
                    <li class="nav-item">
                        <a href="{{ route('transactions.index') }}" class="nav-link @if(request()->is('transactions*')) active @endif">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Transactions</p>
                        </a>
                    </li>
                    @endif

                    @if(Auth::user()->hasAnyPermission(['reports.view', 'logs.view', 'backup.create']))
                    <li class="nav-item has-treeview @if(request()->is(['reports*', 'activity-logs*', 'backup*'])) menu-open @endif">
                        <a href="#" class="nav-link @if(request()->is(['reports*', 'activity-logs*', 'backup*'])) active @endif">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>
                                Reports & Tools
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if(Auth::user()->hasPermissionTo('reports.view'))
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Sales Report</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('logs.view'))
                            <li class="nav-item">
                                <a href="{{ route('activity-logs.index') }}" class="nav-link @if(request()->is('activity-logs*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Activity Logs</p>
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->hasPermissionTo('backup.create'))
                            <li class="nav-item">
                                <a href="{{ route('backup.index') }}" class="nav-link @if(request()->is('backup*')) active @endif">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Backup & Restore</p>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper. Contains page content -->
    @yield('content')

    <!-- Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; {{ date('Y') }} ERP System.</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-inline-block">
            <b>Version</b> 1.0.0
        </div>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
</div>

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
<!-- DataTables -->
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

@stack('scripts')

<!-- Fallback JavaScript for Treeview -->
<script>
function toggleTreeview(event, element) {
    event.preventDefault();
    event.stopPropagation();
    
    var parent = element.parentElement;
    var isOpen = parent.classList.contains('menu-open');
    
    // Close all treeview menus
    var allTreeviews = document.querySelectorAll('.nav-sidebar .has-treeview');
    for (var i = 0; i < allTreeviews.length; i++) {
        allTreeviews[i].classList.remove('menu-open');
    }
    
    // Open current menu if it was closed
    if (!isOpen) {
        parent.classList.add('menu-open');
    }
    
    console.log('Treeview toggled via inline function');
}
</script>

<script>
    // Global success/error message handler
    @if(session('success'))
        toastr.success('{{ session('success') }}');
    @endif
    @if(session('error'))
        toastr.error('{{ session('error') }}');
    @endif

    // Initialize DataTables and AdminLTE
    $(document).ready(function() {
        // Debug: Check elements
        console.log('Document ready');
        console.log('jQuery version:', $.fn.jquery);
        console.log('Font Awesome loaded:', $('.fas').length > 0);
        console.log('AdminLTE loaded:', typeof $.AdminLTE !== 'undefined');
        
        // Initialize DataTables
        $('.datatable').DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "ordering": true,
            "info": true,
            "paging": true
        });
        
        // Initialize AdminLTE components
        if (typeof $.AdminLTE !== 'undefined') {
            console.log('Initializing AdminLTE...');
            $.AdminLTE.init();
        }
        
        // Direct treeview handling
        $(document).on('click', '.nav-sidebar .has-treeview > a', function(e) {
            console.log('Treeview clicked via delegation');
            e.preventDefault();
            e.stopPropagation();
            
            var $parent = $(this).parent();
            var isOpen = $parent.hasClass('menu-open');
            
            // Close all treeview menus first
            $('.nav-sidebar .has-treeview').removeClass('menu-open');
            
            // Open current menu if it was closed
            if (!isOpen) {
                $parent.addClass('menu-open');
            }
            
            console.log('Menu toggled, now open:', !isOpen);
        });
    });
</script>
</body>
</html>
