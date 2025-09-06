<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medo Brand - Dashboard</title>
    <link rel="stylesheet" href="{{asset("dash")}}/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>Medo Brand</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="/"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    </li>
                    <li>
                        <a href="{{route('product.index')}}"><i class="fas fa-box"></i> Products</a>
                    </li>
                    <li>
                        <a href="{{route('staff.index')}}"><i class="fas fa-user-tie"></i> Staff</a>
                    </li>
                    <li>
                        <a href="{{route('job.index')}}"><i class="fa-solid fa-briefcase"></i> Jobs</a>
                    </li>
                    <li>
                        <a href="{{route('customer.index')}}"><i class="fas fa-users"></i> customer </a>
                    </li>

                       <li>
                        <a href="{{route('category.index')}}"><i class="fas fa-tags"></i> Categories</a>
                    </li>

                    <li>
                        <a href="{{route('inventory.index')}}"><i class="fas fa-warehouse"></i> Inventory</a>
                    </li>
                    <li>
                        <a href="/dash/orders"><i class="fas fa-shopping-cart"></i> Orders</a>
                    </li>
                    <li>
                        <a href="cashir"><i class="fas fa-chart-line"></i> Cashir</a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <h1>Dashboard</h1>
                    <p>Welcome back, Admin! Here's what's happening with Medo Brand today.</p>
                </div>
                <div class="header-right">
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search...">
                    </div>
                    <div class="user-profile">
                        <div class="notifications">
                            <i class="fas fa-bell"></i>
                            <span class="badge">3</span>
                        </div>
                        <div class="profile">

                            {{-- <img src="{{asset('storage/staff/'.Auth::guard('web')->user()->admin_image)}}" alt="Admin"> --}}
                            {{-- <span>{{Auth::guard('web')->user()->name}}</span> --}}
                        </div>

                        {{-- @if (Auth::guard('web')->check()) --}}

                          <div>
                            <a href="/logout" class="btn btn-danger text-light"> Log Out </a>
                        </div>

                        {{-- @endif --}}

                    </div>
                </div>
            </header>
