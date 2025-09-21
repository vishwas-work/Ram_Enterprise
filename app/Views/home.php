<?php echo view('layout/header'); ?>

<div class="wrapper">

    <!-- Preloader Start -->
    <div class="se-pre-con" style="display: none;"></div>
    <!-- Preloader Ends -->

    <!-- Start Banner 
============================================= -->
    <!-- Start Banner (Bootstrap 3 only) -->
    <div class="jumbotron" id="home">
        <div class="container" style="margin-top: 10%;">
            <div class="row">
                <!-- Image: left on md+, stacked on xs -->
                <div class="col-sm-6">
                    <img
                        src="<?= base_url('assets/img/illustration/13.jpg') ?>"
                        alt="Automation Solutions"
                        class="img-responsive center-block">
                </div>

                <!-- Text / CTA -->
                <div class="col-sm-6">
                    <!-- Large heading (uses .h1 for bigger text but keeps semantic h2) -->
                    <h2 class="h1">
                        Empowering Industries Through Smart Automation Solutions with <br>

                        <strong style="color: #73581c;">Ram Enterprises</strong>
                    </h2>

                    <!-- Supporting paragraph with Bootstrap lead style -->
                    <p class="lead">
                        Ram Enterprises provides advanced automation solutions that enable businesses to simplify workflows, boost productivity, and achieve sustainable growth. With our expertise, we empower organizations to embrace innovation and operate smarter.
                    </p>

                    <!-- CTA button (large) using Bootstrap glyphicons -->
                    <p>
                        <a href="<?= base_url() ?>#about" class="btn circle btn-md btn-gradient" role="button">
                            Explore Our Services
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- End Banner -->


    <!-- End Banner -->

    <!-- Start Our Features
============================================= -->
    <div id="features" class="core-values-area default-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h4>Our Principles</h4>
                        <h2>Mission, Vision & Values</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="mission-vision-card mv-card-mission">
                        <div class="icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="content">
                            <h3>Our Mission</h3>
                            <p>To empower our customers by delivering innovative solutions, exceptional service, and sustainable value. We are dedicated to building long-term partnerships that drive success and growth.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mission-vision-card mv-card-vision">
                        <div class="icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="content">
                            <h3>Our Vision</h3>
                            <p>To be a leading global supplier of electrical apparatus and critical assemblies, establishing Ram Enterprises as the world’s most preferred brand for quality, reliability, and innovation through best-in-class practices.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="values-area">
                        <h3 class="text-center">Our Core Values</h3>
                        <div class="values-items-container">
                            <!-- Single Value -->
                            <div class="value-item">
                                <div class="icon"><i class="fas fa-hands-helping"></i></div>
                                <h4>Respect</h4>
                                <p>We honor and value everyone’s ideas and presence.</p>
                            </div>
                            <!-- End Single Value -->
                            <!-- Single Value -->
                            <div class="value-item">
                                <div class="icon"><i class="fas fa-search"></i></div>
                                <h4>Transparency</h4>
                                <p>We are open, truthful, and accountable.</p>
                            </div>
                            <!-- End Single Value -->
                            <!-- Single Value -->
                            <div class="value-item">
                                <div class="icon"><i class="fas fa-users"></i></div>
                                <h4>Collaboration</h4>
                                <p>We actively share ideas and work together effectively.</p>
                            </div>
                            <!-- End Single Value -->
                            <!-- Single Value -->
                            <div class="value-item">
                                <div class="icon"><i class="fas fa-chart-line"></i></div>
                                <h4>Evaluation</h4>
                                <p>We learn, assess, and enhance our performance.</p>
                            </div>
                            <!-- End Single Value -->
                            <!-- Single Value -->
                            <div class="value-item">
                                <div class="icon"><i class="fas fa-heartbeat"></i></div>
                                <h4>Well-being</h4>
                                <p>We prioritize our health and mental well-being.</p>
                            </div>
                            <!-- End Single Value -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Our Core Values -->

    <!-- Start Our About
============================================= -->
    <div id="about" class="about-area default-padding-top bg-gray">
        <div class="container">
            <div class="about-items">
                <div class="row">
                    <!-- <div class="col-lg-8 offset-lg-2 text-center"> -->
                    <div class="heading">
                        <div class="col-lg-8 offset-lg-2 text-center">
                            <h4 style="text-align: center ;">Our Services</h4>
                        </div>
                        <h2 style="text-align:center;">Innovating Your Operations</h2>
                        <p>
                            We specialize in intelligent automation solutions that streamline processes, enhance productivity, and maximize operational efficiency. With a focus on quality and expertise, Ram Enterprises empowers businesses to achieve more. </p>
                    </div>
                    <!-- </div> -->
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <!-- Vertical Nav Tabs -->
                        <ul class="nav nav-pills flex-column services-tab-pills">
                            <li class="nav-item">
                                <a href="#tab1" data-toggle="tab" class="nav-link active"><i class="flaticon-chip"></i> PLC &amp; HMI</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab2" data-toggle="tab" class="nav-link"><i class="flaticon-data-analytics"></i> LabVIEW</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab3" data-toggle="tab" class="nav-link"><i class="flaticon-panel"></i> Control Panel</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab4" data-toggle="tab" class="nav-link"><i class="flaticon-stopwatch"></i> Endurance Test</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab5" data-toggle="tab" class="nav-link"><i class="flaticon-quality-control"></i> EOL</a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab6" data-toggle="tab" class="nav-link"><i class="flaticon-iot"></i> IoT , Python and Industry 4.0 </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-8">
                        <!-- Tab Content -->
                        <div id="tabsContent" class="tab-content wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                            <div id="tab1" class="tab-pane fade active show">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-md-12 thumb">
                                        <img class="border-radius" src="<?= base_url('assets/img/plc_hmi/1.jpeg') ?>" alt="PLC & HMI Service">
                                    </div>
                                    <div class="col-lg-7 col-md-12 info">

                                        <h3>Smart PLC & HMI Solutions </h3>
                                        <p>
                                            Our skilled engineers design and implement PLC and HMI systems that maximize control, enhance productivity, and simplify complex industrial operations. </p>
                                        <a class="btn-simple" href="<?= base_url('plc-hmi') ?>"><i class="fas fa-angle-right"></i> Read More</a>
                                    </div>
                                </div>
                            </div>
                            <div id="tab2" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-md-12 thumb">
                                        <img class="border-radius" src="<?= base_url('assets/img/lab_view/i.webp') ?>" alt="LabVIEW Service">
                                    </div>
                                    <div class="col-lg-7 col-md-12 info">
                                        <h3>LabVIEW & NI Solutions</h3>
                                        <p>
                                            Ram Enterprises LabVIEW delivers advanced system design, automation, and test & measurement solutions using National Instruments hardware and LabVIEW software, enabling precise and efficient operations. </p>
                                        <a class="btn-simple" href="<?= base_url('lab-view') ?>"><i class="fas fa-angle-right"></i> Read More</a>
                                    </div>
                                </div>
                            </div>
                            <div id="tab3" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-md-12 thumb">
                                        <img class="border-radius" src="<?= base_url('assets/img/control_panel/c.webp') ?>" alt="Control Panel Service">
                                    </div>
                                    <div class="col-lg-7 col-md-12 info">
                                        <h3>Custom Control Panel Design</h3>
                                        <p>
                                            Ram Enterprises Control Panel delivers tailored control panel solutions that streamline operations, improve safety, and increase productivity. Our team ensures every system is engineered for performance and reliability.
                                        </p>
                                        <a class="btn-simple" href="<?= base_url('control-panel') ?>"><i class="fas fa-angle-right"></i> Read More</a>
                                    </div>

                                </div>
                            </div>
                            <div id="tab4" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-md-12 thumb">
                                        <img class="border-radius" src="<?= base_url('assets/img/endurance/Machines.jpg') ?>" alt="Endurance Test Service">
                                    </div>
                                    <div class="col-lg-7 col-md-12 info">
                                        <h3>Advanced Endurance Testing</h3>
                                        <p>
                                            We provide cutting-edge software solutions to test and verify the robustness, durability, and efficiency of products and systems over prolonged use.
                                        </p>

                                        <a class="btn-simple" href="<?= base_url('endurance-test') ?>"><i class="fas fa-angle-right"></i> Read More</a>
                                    </div>
                                </div>
                            </div>
                            <div id="tab5" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-md-12 thumb">
                                        <img class="border-radius" src="<?= base_url('assets/img/eol/eol.jpg') ?>" alt="EOL Service">
                                    </div>
                                    <div class="col-lg-7 col-md-12 info">
                                        <h3>Advanced EOL Solutions</h3>
                                        <p>
                                            At Ram Enterprises, we provide software applications that optimize quality assurance, simplify end-of-line operations, and boost overall manufacturing efficiency.
                                        </p>

                                        <a class="btn-simple" href="<?= base_url('eol') ?>"><i class="fas fa-angle-right"></i> Read More</a>
                                    </div>
                                </div>
                            </div>
                            <div id="tab6" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-md-12 thumb">
                                        <img class="border-radius" src="<?= base_url('assets/img/iot/iot.jpg') ?>" alt="IoT Service">
                                    </div>
                                    <div class="col-lg-7 col-md-12 info">
                                        <h3>Smart Manufacturing & IoT , Python</h3>

                                        <p>
                                            We provide cutting-edge IoT and Industry 4.0 applications that transform operations, improve efficiency, and open new possibilities for industrial growth.
                                        </p>
                                        <a class="btn-simple" href="<?= base_url('iot') ?>"><i class="fas fa-angle-right"></i> Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Our About -->

    <!-- Start Fun Factor Area
============================================= -->
    <div class="fun-factor-area bg-gray default-padding d-none">
        <!-- Fixed BG -->
        <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/map.svg') ?>);"></div>
        <!-- Fixed BG -->
        <div class="container">
            <div class="client-items text-center">
                <div class="row">
                    <div class="col-lg-3 col-md-6 item">
                        <div class="fun-fact">
                            <div class="timer" data-to="687" data-speed="5000">687</div>
                            <span class="medium">Projects Executed</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 item">
                        <div class="fun-fact">
                            <div class="timer" data-to="2348" data-speed="5000">2348</div>
                            <span class="medium">Data Analytics</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 item">
                        <div class="fun-fact">
                            <div class="timer" data-to="450" data-speed="5000">450</div>
                            <span class="medium">Data Management</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 item">
                        <div class="fun-fact">
                            <div class="timer" data-to="1200" data-speed="5000">1200</div>
                            <span class="medium">Satisfied Customers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Fun Factor Area -->

    <!-- Start Work Process Area
============================================= -->
    <div id="process" class="work-process-area bg-gray default-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h4>Work Process</h4>
                        <h2>How We Work</h2>
                    </div>
                </div>
            </div>
            <div class="works-process-items text-center">
                <div class="row">
                    <!-- Single Item -->
                    <div class="col-lg-3 single-item">
                        <div class="item">

                            <div class="icon">
                                <i class="fas fa-lightbulb"></i>
                                <span>01</span>
                            </div>
                            <div class="info">
                                <h4>Ideate &amp; Define</h4>
                                <p>We identify goals, gather insights, and analyze requirements to build a solid project foundation.</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-lg-3 single-item">
                        <div class="item">
                            <div class="icon">
                                <i class="fas fa-tasks"></i>
                                <span>02</span>
                            </div>
                            <div class="info">
                                <h4>Plan &amp; Strategize</h4>
                                <p>Our team creates a detailed roadmap, defining project scope, assessing risks, and preparing conceptual designs.</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-lg-3 single-item">
                        <div class="item">
                            <div class="icon">
                                <i class="fas fa-cogs"></i>
                                <span>03</span>
                            </div>
                            <div class="info">
                                <h4>Develop &amp; Integrate</h4>
                                <p>We build solutions with precision, integrate hardware and software, and perform rigorous testing for quality assurance.</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-lg-3 single-item">
                        <div class="item">
                            <div class="icon">
                                <i class="fas fa-rocket"></i>
                                <span>04</span>
                            </div>
                            <div class="info">
                                <h4>Implement &amp; Support</h4>
                                <p>We manage installation, provide training, and deliver ongoing support to ensure a seamless project handover and success.</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
        </div>
    </div>

    <!-- End Work Process Area -->

    <!-- Start Skill Area
============================================= -->


















    <div id="skill" class="expertise-area default-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h4>Our Skills</h4>
                        <h2>Core Expertise</h2>
                        <p style="text-align: left;">We excel in a wide range of automation technologies, delivering specialized solutions to meet complex industrial demands. Our proficiency ensures quality, reliability, and innovation in every project.</p>
                    </div>
                </div>
            </div>
            <div class="values-items-container expertise-items-container">
                <!-- Single Item -->
                <div class="value-item">
                    <iconify-icon icon="devicon:labview-wordmark" width="50" height="50"></iconify-icon>
                    <h4>LabVIEW Solutions</h4>
                    <p>Advanced system design, automation, and test solutions using NI hardware and software.</p>
                </div>
                <!-- End Single Item -->
                <!-- Single Item -->
                <div class="value-item">
                    <div class="icon"><img src="<?= base_url('assets/icon/plc.png') ?>" alt="PLC &amp; HMI Programming"></div>

                    <h4>PLC &amp; HMI Programming</h4>
                    <p>Robust programming for Siemens, Allen-Bradley, and more, ensuring reliable control systems.</p>
                </div>
                <!-- End Single Item -->
                <!-- Single Item -->
                <div class="value-item">
                    <!-- C:\xampp\htdocs\CodeIginoter\public\assets\icon -->
                    <div class="icon"><img src="<?= base_url('assets/icon/control-panel.png') ?>" alt="Control Panel Design"></div>
                    <h4>Control Panel Design</h4>
                    <p>Custom design and wiring of control panels for industrial automation and process control.</p>
                </div>
                <!-- End Single Item -->
                <!-- Single Item -->
                <div class="value-item">
                    <div class="icon"><img src="<?= base_url('assets/icon/tensile.png') ?>" alt="EOL Testing"></div>
                    <h4>EOL Testing</h4>
                    <p>End-of-Line testing solutions to ensure product quality and performance before market release.</p>
                </div>
                <!-- End Single Item -->
                <!-- Single Item -->
                <div class="value-item">
                    <div class="icon">
                        <div class="icon"><img src="<?= base_url('assets/icon/endurance.png') ?>" alt="Endurance Testing"></div>
                    </div>
                    <h4>Endurance Testing</h4>
                    <p>Comprehensive performance and endurance testing to guarantee product reliability and longevity.</p>
                </div>
                <!-- End Single Item -->
                <!-- Single Item -->
                <div class="value-item">
                    <div class="icon"><img src="<?= base_url('assets/icon/iot.png') ?>" alt="IoT &amp; Industry 4.0"></div>
                    <h4>IoT &amp; Industry 4.0</h4>
                    <p>Implementing smart factory solutions for digital transformation and enhanced connectivity.</p>
                </div>
                <!-- End Single Item -->
            </div>
        </div>
    </div>
    <!-- End Skill Area -->

    <!-- Start Testimonials Area
============================================= -->
    <div class="testimonials-area default-padding-bottom d-none">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h4>Testimonials</h4>
                        <h2>
                            What people say
                        </h2>
                    </div>
                </div>
            </div>
            <div class="testimonial-items text-center">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <div class="carousel slide" data-ride="carousel" id="testimonial-carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <i class="ti-quote-left"></i>
                                    <p>
                                        Understood instrument or do connection no appearance do invitation. Dried quick
                                        round it or order. Add past see west felt did any. Say out noise you taste merry
                                        plate you share. My resolve arrived is we chamber be removal.
                                    </p>
                                    <h4>Junl Sarukh</h4>
                                    <span>CEO of Softing</span>
                                </div>
                                <div class="carousel-item">
                                    <i class="ti-quote-left"></i>
                                    <p>
                                        Understood instrument or do connection no appearance do invitation. Dried quick
                                        round it or order. Add past see west felt did any. Say out noise you taste merry
                                        plate you share. My resolve arrived is we chamber be removal.
                                    </p>
                                    <h4>Anil Spia</h4>
                                    <span>Director of Softing</span>
                                </div>
                                <div class="carousel-item">
                                    <i class="ti-quote-left"></i>
                                    <p>
                                        Understood instrument or do connection no appearance do invitation. Dried quick
                                        round it or order. Add past see west felt did any. Say out noise you taste merry
                                        plate you share. My resolve arrived is we chamber be removal.
                                    </p>
                                    <h4>Paul Munni</h4>
                                    <span>Developer of Softing</span>
                                </div>
                            </div>
                            <!-- End Carousel Content -->

                            <!-- Carousel Indicators -->
                            <ol class="carousel-indicators">
                                <li data-target="#testimonial-carousel" data-slide-to="0" class="active">
                                    <img src="<?= base_url('assets/img/team/1.jpg') ?>" alt="Thumb">
                                </li>
                                <li data-target="#testimonial-carousel" data-slide-to="1">
                                    <img src="<?= base_url('assets/img/team/2.jpg') ?>" alt="Thumb">
                                </li>
                                <li data-target="#testimonial-carousel" data-slide-to="2">
                                    <img src="<?= base_url('assets/img/team/3.jpg') ?>" alt="Thumb">
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Testimonials Area -->

    <!-- Start Contact Area
============================================= -->
    <div id="contact" class="contact-area default-padding">
        <div class="container">
            <div class="contact-items">
                <div class="row">
                    <div class="col-lg-4 left-item">
                        <div class="info-items">
                            <!-- Single Item -->
                            <div class="item">
                                <div class="icon">
                                    <i class="flaticon-location"></i>
                                </div>
                                <div class="info">
                                    <h5>Our Locations</h5>
                                    <div class="location-item">
                                        <strong>Nashik (Head Office)</strong>
                                        <p>Muley I Square, Gangamai Construction, Shop, No. 120, Ambad MIDC, Nashik 422007</p>
                                    </div>
                                    <div class="location-item mt-3">
                                        <strong>Pune</strong>
                                        <p>Plote No. 165/1/9 Near Bharat Gas, T Block, Pune- 411026</p>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="item">
                                <div class="icon">
                                    <i class="flaticon-call-1"></i>
                                </div>
                                <div class="info">
                                    <h5>Make a Call</h5>
                                    <p>+91-9623773979</p>
                                </div>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="item">
                                <div class="icon">
                                    <i class="flaticon-email"></i>
                                </div>
                                <div class="info">
                                    <h5>Send a Mail</h5>
                                    <p>ramenterprises853@gmail.com</p>
                                </div>
                            </div>
                            <!-- End Single Item -->
                        </div>
                    </div>
                    <div class="col-lg-8 right-item">
                        <h2>Ready to start your project? <br> Let's talk.</h2>
                        <p>
                            We're here to help you achieve your automation goals. Fill out the form below, and one of our experts will get back to you shortly.
                        </p>
                        <form id="addForm" class="contact-form bv-form" novalidate="novalidate"><button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input class="form-control" id="name" name="name" placeholder="Full Name *" type="text" data-bv-field="name">
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="name" data-bv-result="NOT_VALIDATED" style="display: none;">Name is required.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input class="form-control" id="email" name="email" placeholder="Email Address *" type="email" data-bv-field="email">
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="email" data-bv-result="NOT_VALIDATED" style="display: none;">Email Key is required.</small><small class="help-block" data-bv-validator="emailAddress" data-bv-for="email" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter a valid email address</small>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            </div>
                                            <input class="form-control" id="phone" name="phone" placeholder="Phone Number *" type="text" data-bv-field="phone">
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="phone" data-bv-result="NOT_VALIDATED" style="display: none;">Phone Key is required.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group comments">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                                            </div>
                                            <textarea class="form-control" id="comments" name="comments" placeholder="Tell us about your project *" data-bv-field="comments"></textarea>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="comments" data-bv-result="NOT_VALIDATED" style="display: none;">Subject is required.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 text-right">
                                    <button type="submit" name="submit1" id="submit1" class="btn circle btn-md btn-gradient" style="background-color: #000000;">
                                        Send Message <i class="fa fa-paper-plane"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php echo view('layout/footer'); ?>