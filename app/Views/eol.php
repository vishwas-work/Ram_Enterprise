<?= $this->include('layout/header') ?>

<!-- Start Breadcrumb ============================================= -->
<div class="breadcrumb-area gradient-bg text-light text-center">
    <!-- Fixed BG -->
    <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/shape/1.png') ?>);"></div>
    <!-- Fixed BG -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h1>End of Line</h1>
                <ul class="breadcrumb">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="<?= base_url() ?>#about">Services</a></li>
                    <li class="active">EOL</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumb -->

<!-- Start Services Single ============================================= -->
<div class="services-single-area default-padding faq-area">
    <div class="container">
        <div class="row">
            <!-- Services Content -->
            <div class="col-lg-8 services-content">
                <div class="row">
                    <div class="col-lg-12">
                        <h2>End-of-Line Solutions</h2>
                    </div>
                    <div class="col-lg-12">
                        <p>
                            We provide comprehensive end-of-line software solutions designed to optimize quality control and streamline manufacturing processes. Our advanced applications enhance efficiency, ensure superior product quality, reduce waste, and maximize productivity. Leveraging our expertise in industrial automation and data analysis, we help businesses achieve consistent excellence at every stage of production. </p>
                    </div>
                </div>
                <!-- C:\xampp\htdocs\CodeIginoter\public\assets\ram\sidepage\eol.webp -->
                <?= view('service-image', ['imageSrc' => 'assets/ram/sidepage/eol.webp', 'imageAlt' => 'End of Line Testing' ,'height'=>'500px']) ?>

                <div class="expertise-area default-padding-top" id="expertise">
                    <div class="site-heading text-center" style="margin-bottom: 40px;">
                        <h4>Our Expertise</h4>
                        <h2>Delivering solutions that drive efficiency and innovation</h2>
                    </div>
                    <div class="values-items-container expertise-items-container">
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <h4>End-of-Line Software Development</h4>
                            <p>Designing advanced software solutions to optimize production and quality control.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h4>Quality Control Systems</h4>
                            <p>Implementing robust systems to ensure consistent product excellence.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h4>Data Analysis & Reporting</h4>
                            <p>Leveraging analytics for actionable insights and performance improvement.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <h4>Production Monitoring & Efficiency</h4>
                            <p>Streamlining processes to maximize operational efficiency.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-plug"></i>
                            </div>
                            <h4>Integration & Connectivity</h4>
                            <p>Seamlessly connecting machines, systems, and data for smooth industrial automation.</p>
                        </div>
                        <!-- End Single Item -->
                    </div>
                </div>

            </div>
            <!-- End Services Content -->

            <!-- Services Sidebar -->
            <div class="col-lg-4 services-sidebar">

                <?= view('layout/sidebar', ['activeService' => 'eol']) ?>

            </div>
            <!-- End Services Sidebar -->
        </div>
    </div>
</div>
<!-- End Services Single -->

<?= $this->include('layout/footer') ?>