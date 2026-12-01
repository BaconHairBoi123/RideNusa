<!-- resources/views/user/layouts/head.blade.php -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ride Nusa')</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo/logo_web_ridenusa_transparan.png') }}" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom-animate.css') }}" />
    <!-- Font Awesome is served locally below to avoid loading it twice. -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-all.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/odometer.min.css') }}" />

    @unless (request()->routeIs('user.home'))
        <link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/jarallax.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/timePicker.css') }}" />
    @endunless

    <!-- Module CSS: the home page loads only the sections it renders. -->
    @if (request()->routeIs('user.home'))
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/slider.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/footer.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/services.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/about.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/counter.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/listing.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/faq.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/call.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/lets-talk.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/process.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/why-choose.css') }}" />
    @else
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/slider.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/footer.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/sliding-text.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/services.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/about.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/booking.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/counter.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/listing.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/video.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/pricing.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/popular-car.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/testimonial.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/faq.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/team.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/call.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/download-app.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/brand.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/blog.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/lets-talk.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/process.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/why-choose.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/gallery.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/error.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/shop.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}" />
    @endif

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" />

    @stack('styles')

    <style>
        /* Fix spacing for motorcycle info items globally */
        ul.listing-one__meta li {
            display: flex !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            gap: 5px !important;
        }
        ul.listing-one__meta li .text p {
            margin: 0 !important;
            white-space: nowrap !important;
        }
    </style>
</head>
