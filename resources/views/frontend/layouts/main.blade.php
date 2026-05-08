<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> @yield('title') </title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Language" content="vi" />
    <meta name="keywords" content="@yield('keywords')" />
    <meta name="description" content="@yield('description')" />
    <meta name="abstract" content="@yield('abstract')" />
    <meta name="robots" content="noindex,nofollow,noodp" />
    <meta name="revisit-after" content="1 days" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta property="og:image" content="@yield('image')" />
    <meta property="og:image:alt" content="@yield('image')" />
	<meta name="google-site-verification" content="tLAsuu8g18cQqxeBwyGxGhyyOkXO1pV8eubVPS3eBpo" />

    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:type" content="article">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('description')">
    <link rel="shortcut icon" href="{{URL::to('/favicon.ico')}}" />
    <script type="text/javascript" src="{{ asset('lib/jquery/jquery-3.2.1.min.js') }} "></script>
		
	<meta name="copyright" content="Copyright (c) by {{ makeLink('home') }}" />
	<meta name="author" content="rokotravel" />
	<meta http-equiv="audience" content="General" />
	<meta name="resource-type" content="Document" />
	<meta name="distribution" content="Global" />
	<meta name="revisit-after" content="1 days" />
	<meta name="GENERATOR" content="{{ makeLink('home') }}" />
	<meta name="application-name" content="@yield('title')" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width">
	<meta name="theme-color" content="#fff" />
	<link rel="alternate" href="{{ url()->full() }}" hreflang="vi-vn" />
	<link rel="canonical" href="{{ url()->full() }}" />
	<!-- facebook --> 
	<meta property="og:locale" content="vi_VN" />
	<meta property="og:site_name" content="@yield('title')" />
	<meta property="og:url" content="{{ url()->full() }}" />
	<meta property="og:type" content="@yield('title')" />
	<meta property="og:title" content="@yield('title')" />
	<meta property="og:description" content="@yield('description')" />
	<meta property="og:image" content="@yield('image')" />
	<meta property="og:image:width" content="900" />
	<meta property="og:image:height" content="420" />
	
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/bootstrap-4.5.3-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('font/fontawesome-5.13.1/css/all.min.css') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('lib/wow/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/slick-1.8.1/css/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/slick-1.8.1/css/slick-theme.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/lightbox-plus/css/lightbox.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/reset.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/jquery.fancybox.min.css') }}">
    

    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/stylesheet-2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/header.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/footer.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/cart.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/auth.css') }}">
    <link rel="stylesheet" href="/public/frontend/fontawesome-free-6.2.1-web/css/all.css">
    <link rel="stylesheet" href="/public/frontend/themify-icons/themify-icons.css">


    @yield('code_schema')
    @yield('css')
</head>

<body class="template-search">
    <div class="wrapper home">
        <!-- Navbar -->
        @include('frontend.partials.header')
        <!-- /.navbar -->
        @yield('content')
        @include('frontend.partials.footer')
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="{{ asset('lib/lightbox-plus/js/lightbox-plus-jquery.min.js') }}"></script>
    {{--<script type="text/javascript" src="{{ asset('lib/lightbox-plus/js/lightbox-plus-jquery.min.js') }}"></script>--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script type="text/javascript" src="{{ asset('lib/bootstrap-4.5.3-dist/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('lib/wow/js/wow.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('lib/slick-1.8.1/js/slick.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('frontend/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{asset('lib/sweetalert2/js/sweetalert2.all.min.js')}}"></script>
    <script type="text/javascript" src="{{ asset('frontend/js/main.js') }}"></script>
    {{--<script src="{{ asset('lib/components/js/Cart.js') }}"></script>--}}
    <script src="{{ asset('lib/components/js/Compare.js') }}"></script>
    <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js' crossorigin="anonymous"></script>
    <script>
        new WOW().init();
        $(function() {
            $(document).on('click','.pt_icon_right',function(){
                event.preventDefault();
                $(this).parent('a').parent('li').children("ul").slideToggle();
                $(this).parent('a').parent('li').toggleClass('active');
            });
            $(document).on('click','.btn-sb-toogle',function(){
                $(this).parents('.box-list-fill').find('.fill-list-item').slideToggle();
                $(this).toggleClass('active');
            });
        })
    </script>
    <script>            
        $(document).on('click','.checkmark',function(){
            let urlImage = $(this).attr('data-url');            
            $(this).parents('.product-grid__thumbnail').find('.big-image').attr('src', urlImage);
            $(this).parents('.product-grid__thumbnail').find('.checkmark').removeClass('active');
            $(this).addClass('active');
        })
    </script>    
    @yield('js')
</body>
</html>
