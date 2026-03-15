<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soto Bangkong Jakarta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/normalize.css') }}" type="text/css" media="screen">
    <link rel="stylesheet" href="{{ asset('assets/css/grid.css') }}" type="text/css" media="screen">
    <link rel="stylesheet" href="{{ asset('assets/css/flexslider.css') }}" type="text/css" media="screen">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" media="all">
    <link rel="stylesheet" href="{{ asset('assets/css/superslides.css') }}" type="text/css" media="screen">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css" media="screen">
    <link rel="stylesheet" href="{{ asset('assets/css/col.css') }}" type="text/css" media="screen">

    <link href='http://fonts.googleapis.com/css?family=Montserrat:400,700|Open+Sans:400,700' rel='stylesheet' type='text/css'>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
</head>
<body>

<div id="main">
    <div class="wrapper">

        <div class="navigation menu">
            <div class="nav-button transition">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="inner">
                <div class="photo-holder">
                    <img src="{{ asset('assets/images/logo2.png') }}" class="respimg" alt="Logo">
                </div>
                
                <div class="link-holder" id="nav">
                    <ul>
                        <li><a href="#about" class="scroll-link">About Us</a></li>
                        <li><a href="#menu" class="scroll-link">Menu</a></li>
                        <li class="left-side"><a href="#services" class="scroll-link">Services</a></li>
                        <li class="right-side"><a href="#outlet" class="scroll-link">Outlet</a></li>
                        <li><a href="#gallery" class="scroll-link">Gallery</a></li>
                        <li><a href="#contacts" class="scroll-link">Contact Us</a></li>          
                    </ul>
                </div>
            </div>
        </div>
        @yield('content')
        
        <div id="footer" class="sections ws">
            <div class="content">
                <div class="container">
                    <a class="to-top" href="#intro"><i class="fa fa-angle-up transition"></i></a>
                    <div class="clear"></div>
                    <p><center>Soto Bangkong Jakarta © {{ date('Y') }} All rights reserved.</center></p>
                </div>
            </div>
        </div>
        </div></div><script type="text/javascript" src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jpreloader.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/smoothscroll.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.easing.1.3.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/superslides.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/mixitup.js') }}"></script>
<script type="text/javascript" defer src="{{ asset('assets/js/jquery.flexslider.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.parallax-1.1.3.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.scrollTo-1.4.2-min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.nav.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/fitvids.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/zoom.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.hammer.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.sticky.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/scripts.js') }}"></script>

</body>
</html>