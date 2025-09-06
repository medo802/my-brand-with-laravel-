<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medo Brand - Premium Clothing & Fashion</title>
    <meta name="description" content="Discover premium clothing and fashion at Medo Brand. Shop the latest trends with quality materials and contemporary design.">
    <link rel="stylesheet" href="{{asset('ecom')}}/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="/"><h1>Medo Brand</h1></a>
                </div>

                <nav class="nav">
                    <ul class="nav-list">
                        <li><a href="/" class="nav-link active">Home</a></li>
                        <li><a href="/products" class="nav-link">Products</a></li>
                        <li><a href="/about" class="nav-link">About</a></li>
                        <li><a href="/contact" class="nav-link">Contact</a></li>
                    </ul>
                </nav>






                   <div >

                    @if (Auth::guard('web')->check())

                       <a href="/cart" class="cart-icon" aria-label="Shopping cart">
                        <i class="fas fa-shopping-bag"></i>
                        {{-- <span class="cart-count">0</span> --}}
                    </a>

                    <a href="/logout" class="btn btn-primary" style="margin-left: 50px"> Logout </a>

                    @else

                       <a href="/register" class="btn "> Register </a>
                    <a href="/login" class="btn btn-success"> Login </a>
                    @endif





                   </div>

                </div>
            </div>
        </div>
    </header>




