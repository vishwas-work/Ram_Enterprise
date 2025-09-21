<!DOCTYPE html>
<html lang="en">


<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Ram Enterprises Pvt Ltd">

    <!-- ========== Page Title ========== -->
    <title>Ram Enterprises Pvt Ltd</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="<?= base_url('assets/icon/r.png') ?>" type="image/x-icon">

    <!-- ========== Start Stylesheet ========== -->
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/font-awesome.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/themify-icons.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/flaticon-set.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/magnific-popup.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/owl.carousel.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/owl.theme.default.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/animate.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootsnav.css') ?>" rel="stylesheet">

    <link href="<?= base_url('assets/css/custom.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/responsive.css') ?>" rel="stylesheet">
    <!-- ========== End Stylesheet ========== -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrapValidator.css') ?>">

    <link rel="stylesheet" href="<?= base_url('assets/css/pnotify.custom.min.css') ?>">
    <!-- ========== Google Fonts ========== -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Custom colorful styles */
        .navbar {
            background: linear-gradient(135deg, #ff7e5f, #feb47b, #86a8e7, #91eae4) !important;
            border: none !important;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            padding: 5px 15px;
        }

        .navbar-nav>li>a {
            color: #fff !important;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            padding: 20px 15px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav>li>a:after {
            content: '';
            position: absolute;
            bottom: 15px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #fff;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-nav>li>a:hover:after {
            width: 70%;
        }

        .attr-nav ul li a {
            color: #fff !important;
            font-size: 20px;
            padding: 20px 15px;
        }

        .top-search {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px;
            border-radius: 4px;
            margin: 8px 0;
        }

        .top-search .form-control {
            background: rgba(255, 255, 255, 0.8);
            border: none;
            border-radius: 20px;
            color: #333;
        }

        .top-search button {
            background: transparent;
            border: none;
            color: #fff;
        }

        .side {
            background: linear-gradient(135deg, #ff7e5f, #feb47b, #86a8e7);
            color: #fff;
        }

        .side .close-side {
            color: #fff;
        }

        .side .widget .title {
            color: #fff;
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 10px;
        }

        .side .contact li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .side .widget ul li a {
            color: #fff;
            transition: all 0.3s ease;
            padding: 5px 0;
            display: block;
        }

        .side .widget ul li a:hover {
            color: #ffeb3b;
            padding-left: 5px;
        }

        .navbar-toggle {
            border: none;
        }

        .navbar-toggle .icon-bar {
            background: #fff;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar-nav>li>a {
                padding: 10px 15px;
            }

            .attr-nav ul li a {
                padding: 15px 10px;
            }

            .navbar {
                background: linear-gradient(135deg, #ff7e5f, #86a8e7) !important;
            }
        }

        /* Text Rotator Animation */
        .text-rotator {
            color: #ff7e5f;
            /* Highlight color from the theme */
            display: inline-block;
            /* Ensures proper alignment with surrounding text */
            vertical-align: baseline;
        }

        /* Custom Services Section with Vertical Tabs */
        .services-tab-pills .nav-link {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            background-color: #f8f9fa;
            color: #333;
            text-align: left;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .services-tab-pills .nav-link i {
            font-size: 24px;
            margin-right: 15px;
            width: 30px;
            text-align: center;
            color: #ff7e5f;
            /* Use a theme color */
        }

        .services-tab-pills .nav-link.active,
        .services-tab-pills .nav-link:hover {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .services-tab-pills .nav-link.active i,
        .services-tab-pills .nav-link:hover i {
            color: #fff;
        }

        #tabsContent .tab-pane {
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        /* Custom Work Process Section */
        .work-process-area .single-item .item {
            background: #ffffff;
            padding: 10px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
            transition: all 0.3s ease-in-out;
            position: relative;
            z-index: 1;
            margin-top: 30px;
            border-top: 4px solid transparent;
            height: 100%;
        }

        .work-process-area .single-item .item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-top-color: #ff7e5f;
            /* Theme color */
        }

        .work-process-area .item .icon {
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .work-process-area .item .icon i {
            font-size: 50px;
            line-height: 1;
            color: #ff7e5f;
            /* Theme color */
        }





        .work-process-area .item .icon span {
            background: #ff7e5f;
            box-shadow: 0 0 0 5px #f7f7f7;
            /* Match bg-gray */
            position: absolute;
            right: -10px;
            top: -10px;
            height: 35px;
            width: 35px;
            line-height: 35px;
            border-radius: 50%;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
        }

        .work-process-area .item .info ul {
            list-style: none;
            padding: 0;
            margin: 20px 0 0 0;
            text-align: left;
        }

        .work-process-area .item .info ul li {
            /* padding-left: 22px; */
            position: relative;
            margin-bottom: 0px;
            font-size: 15px;
        }

        .work-process-area .item .info ul li::before {
            content: '\f00c';
            /* FontAwesome check icon */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 3px;
            color: #28a745;
            /* A success green */
            font-size: 14px;
        }

        /* Connecting arrows for Work Process section */
        .work-process-area .single-item:not(:last-child) .item::after {
            content: '\f30b';
            /* Font Awesome 5 long-arrow-alt-right */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 50%;
            right: -48px;
            /* Position in the middle of the gutter */
            transform: translateY(-50%);
            font-size: 36px;
            color: #ff7e5f;
            opacity: 0.4;
            transition: all 0.3s ease;
            z-index: -1;
            /* Place it behind the next card */
        }

        .work-process-area .single-item .item:hover::after {
            opacity: 0.8;
            transform: translateY(-50%) scale(1.1);
        }

        @media (max-width: 991px) {
            .work-process-area .single-item:not(:last-child)::after {
                display: none;
            }
        }

        /* Custom Core Values Section */
        .core-values-area {
            background-color: #ffffff;
        }

        .mission-vision-card {
            background: #fff;
            border-radius: 10px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #eee;
        }

        .mission-vision-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .mission-vision-card .icon {
            font-size: 48px;
            margin-right: 25px;
        }

        .mission-vision-card.mv-card-mission .icon {
            color: #ff7e5f;
            /* Theme color */
        }

        .mission-vision-card.mv-card-vision .icon {
            color: #86a8e7;
            /* Another theme color */
        }

        .mission-vision-card .content h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .mission-vision-card .content p {
            margin-bottom: 0;
            line-height: 1.7;
        }

        .values-area {
            margin-top: 50px;
        }

        .values-area h3 {
            margin-bottom: 40px;
            font-size: 28px;
            font-weight: 700;
        }

        .values-items-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .value-item {
            background: #f9faff;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            border: 1px solid #e7e7e7;
            transition: all 0.3s ease;
            flex: 1 1 calc(20% - 20px);
            min-width: 200px;
        }

        .value-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: #ff7e5f;
        }

        .value-item .icon {
            font-size: 40px;
            color: #ff7e5f;
            /* Theme color */
            margin-bottom: 15px;
        }

        .value-item h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .value-item p {
            font-size: 14px;
            line-height: 1.6;
            color: #666;
        }

        @media (max-width: 1199px) {
            .value-item {
                flex-basis: calc(33.33% - 20px);
                /* 3 items per row */
            }
        }

        @media (max-width: 767px) {
            .mission-vision-card {
                flex-direction: column;
                text-align: center;
            }

            .mission-vision-card .icon {
                margin-right: 0;
                margin-bottom: 20px;
            }

            .value-item {
                flex-basis: calc(50% - 20px);
                /* 2 items per row */
            }
        }

        @media (max-width: 576px) {
            .value-item {
                flex-basis: 100%;
                /* 1 item per row */
            }
        }

        /* Make expertise items 3 per row on large screens */
        .expertise-items-container .value-item {
            flex-basis: calc(33.333% - 20px);
        }

        .work-process-area .item .icon i {


            font-size: 59px !important;
            padding-top: 20px !important;
        }

        /* Custom Contact Form Styles */
        .contact-form .input-group {
            border: 1px solid #e7e7e7;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .contact-form .input-group:focus-within {
            border-color: #ff7e5f;
            box-shadow: 0 0 0 0.2rem rgba(255, 126, 95, 0.25);
        }

        .contact-form .input-group .input-group-prepend .input-group-text {
            background-color: transparent;
            border: none;
            color: #ff7e5f;
            font-size: 16px;
        }

        .contact-form .input-group .form-control {
            border: none;
            box-shadow: none;
        }

        /* Custom Sidebar Widget Styles */
        .sidebar-item {
            margin-bottom: 30px;
            padding: 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .sidebar-item:last-child {
            margin-bottom: 0;
        }

        .sidebar-item .widget-title {
            font-size: 20px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            position: relative;
        }

        .sidebar-item .widget-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 50px;
            height: 2px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            /* Theme gradient */
        }

        /* Services Widget */
        .services-widget .services-list a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 6px;
            color: #555;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
            background: #f9f9f9;
        }

        .services-widget .services-list a:last-child {
            margin-bottom: 0;
        }

        .services-widget .services-list a i {
            margin-right: 12px;
            font-size: 20px;
            width: 25px;
            text-align: center;
            color: #ff7e5f;
            /* Theme color */
            transition: all 0.3s ease;
        }

        .services-widget .services-list a:hover,
        .services-widget .services-list a.active {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transform: translateX(5px);
            box-shadow: 0 4px 10px rgba(255, 126, 95, 0.3);
            border-color: transparent;
        }

        .services-widget .services-list a:hover i,
        .services-widget .services-list a.active i {
            color: #fff;
        }

        /* Contact Widget */
        .contact-widget .contact-list .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .contact-widget .contact-list .contact-item:last-child {
            margin-bottom: 0;
        }

        .contact-widget .contact-item .icon {
            font-size: 20px;
            color: #ff7e5f;
            /* Theme color */
            margin-right: 15px;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            background: #fdf0ec;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .contact-widget .contact-item .info {
            display: flex;
            flex-direction: column;
        }

        .contact-widget .contact-item .info span {
            font-size: 14px;
            color: #888;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .contact-widget .contact-item .info a {
            font-weight: 600;
            color: #333;
            transition: color 0.3s ease;
            word-break: break-word;
        }

        .contact-widget .contact-item .info a:hover {
            color: #ff7e5f;
            /* Theme color */
        }

        /* Reusable Service Page Image Component */
        .service-featured-image {
            margin-bottom: 30px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .service-featured-image img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            /* Ensures the image covers the area without distortion */
            display: block;
        }

        /* Custom Footer Styles */
        footer.bg-dark {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d) !important;
            position: relative;
            overflow: hidden;
            color: rgba(255, 255, 255, 0.8);
        }

        footer .f-item .widget-title {
            color: #fff;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 10px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        footer .f-item.about .footer-logo {
            margin-bottom: 20px;
            max-height: 60px;
            width: auto;
        }

        footer .f-item.about p {
            font-size: 15px;
            line-height: 1.7;
        }

        footer .f-item.link ul {
            padding-left: 0;
            list-style: none;
        }

        footer .f-item.link ul li {
            margin-bottom: 12px;
        }

        footer .f-item.link ul li a {
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            position: relative;
            padding-left: 20px;
        }

        footer .f-item.link ul li a::before {
            content: '\f105';
            /* FontAwesome angle-right */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 2px;
            transition: all 0.3s ease;
            opacity: 0.7;
        }

        footer .f-item.link ul li a:hover {
            color: #fff;
            padding-left: 25px;
        }

        footer .fitem.link ul li a:hover::before {
            color: #fdbb2d;
            opacity: 1;
        }

        footer .f-item.contact .address ul {
            padding-left: 0;
            list-style: none;
            margin-top: 0;
        }

        footer .f-item.contact .address li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 18px;
            color: rgba(255, 255, 255, 0.8);
        }

        footer .f-item.contact .address li .icon {
            font-size: 16px;
            color: #fdbb2d;
            margin-right: 15px;
            padding-top: 5px;
            width: 20px;
        }

        footer .f-item.contact .address li .info {
            flex: 1;
        }

        footer .f-item.contact .address li .info strong {
            display: block;
            color: #fff;
            margin-bottom: 3px;
            font-size: 15px;
        }

        footer .f-item.contact .address li a,
        footer .f-item.contact .address li span {
            color: rgba(255, 255, 255, 0.8);
            transition: color 0.3s ease;
            font-size: 14px;
        }

        footer .f-item.contact .address li a:hover {
            color: #fff;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding: 20px 0;
        }

        .footer-bottom p {
            margin: 0;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .footer-shape {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-repeat: no-repeat;
            background-position: bottom center;
            background-size: cover;
            opacity: 0.05;
            z-index: -1;
        }
    </style>

</head>

<body>

    <!-- Preloader Start -->
    <div class="se-pre-con"></div>

    <?php
    $uri = service('uri');
    // Check if it's the homepage. The homepage might have no segments, or 'home' as the first segment.
    $is_home = ($uri->getTotalSegments() == 0 || $uri->getSegment(1) == 'home');
    ?>

    <header id="home">
        <!-- Start Navigation -->
        <nav class="navbar navbar-default attr-border navbar-fixed dark bootsnav on no-full no-background">

            <!-- Start Top Search -->
            <div class="container">
                <div class="row">
                    <div class="top-search">
                        <div class="input-group">
                            <form action="#">
                                <input type="text" name="text" class="form-control" placeholder="Search">
                                <button type="submit">
                                    <i class="ti-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Top Search -->

            <div class="container">

                <!-- Start Atribute Navigation -->
                <div class="attr-nav">
                    <ul>
                        <li class="side-menu"><a href="#"><i class="ti-menu-alt"></i></a></li>
                    </ul>
                </div>
                <!-- End Atribute Navigation -->

                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand m-0" href="<?= base_url() ?>">
                        <img src="<?= base_url('assets/img/logo.png') ?>" class="logo default" style="height: 80px;" alt="Logo">
                    </a>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
                        <li>
                            <a class="<?= $is_home ? 'smooth-menu' : '' ?>" href="<?= $is_home ? '#home' : base_url() ?>">Home</a>
                        </li>
                        <li>
                            <a class="<?= $is_home ? 'smooth-menu' : '' ?>" href="<?= $is_home ? '#features' : base_url('#features') ?>">Features</a>
                        </li>
                        <li>
                            <a class="<?= $is_home ? 'smooth-menu' : '' ?>" href="<?= $is_home ? '#about' : base_url('#about') ?>">Services</a>
                        </li>
                        <li>
                            <a class="<?= $is_home ? 'smooth-menu' : '' ?>" href="<?= $is_home ? '#process' : base_url('#process') ?>">Process</a>
                        </li>
                        <li>
                            <a class="<?= $is_home ? 'smooth-menu' : '' ?>" href="<?= $is_home ? '#contact' : base_url('#contact') ?>">Contact</a>
                        </li>
                    </ul>
                </div><!-- /.navbar-collapse -->
            </div>

            <!-- Start Side Menu -->
            <div class="side">
                <a href="#" class="close-side"><i class="ti-close"></i></a>
                <!-- <div class="widget">
                    <a href="<?= base_url() ?>">
                        <img src="<?= base_url('assets/img/logo-light.png') ?>" alt="Logo" style="filter: brightness(0) invert(1); max-width: 180px; margin-bottom: 20px;">
                    </a>
                    <p>
                        Anvir Tech Solutions provides innovative automation solutions to empower businesses, optimize processes, and increase productivity.
                    </p>
                </div> -->
                <div class="widget">
                    <h4 class="title">Our Locations</h4>
                    <ul class="contact">
                        <li>
                            <div class="icon">
                                <i class="flaticon-location"></i>
                            </div>
                            <div class="info">
                                <span>Nashik Branch (Head Office)</span> Muley I Square, Gangamai Construction, Shop, No. 120, Ambad MIDC, Nashik 422007
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="flaticon-location"></i>
                            </div>
                            <div class="info">
                                <span>Pune</span> Plote No. 165/1/9 Near Bharat Gas, T Block, Pune- 411026
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="flaticon-email"></i>
                            </div>
                            <div class="info">
                                <span>Email</span> ramenterprises853@gmail.com
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="flaticon-call-1"></i>
                            </div>
                            <div class="info">
                                <span>Phone</span> +91-9623773979
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="widget">
                    <h4 class="title">Our Services</h4>
                    <ul>
                        <li>
                            <a href="<?= base_url('plc-hmi') ?>">PLC &amp; HMI</a>
                        </li>
                        <li>
                            <a href="<?= base_url('lab-view') ?>">LabVIEW</a>
                        </li>
                        <li>
                            <a href="<?= base_url('control-panel') ?>">Control Panel</a>
                        </li>
                        <li>
                            <a href="<?= base_url('endurance-test') ?>">Endurance Test</a>
                        </li>
                        <li>
                            <a href="<?= base_url('eol') ?>">EOL</a>
                        </li>
                        <li>
                            <a href="<?= base_url('iot') ?>">IoT and Industry 4.0</a>
                        </li>
                    </ul>
                </div>

            </div>
            <!-- End Side Menu -->

        </nav>
        <!-- End Navigation -->

    </header>