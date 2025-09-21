<?= $this->include('layout/header') ?>

<!-- Start Breadcrumb ============================================= -->
<div class="breadcrumb-area gradient-bg text-light text-center">
    <!-- Fixed BG -->
    <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/shape/1.png') ?>);"></div>
    <!-- Fixed BG -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h1>Endurance Test</h1>
                <ul class="breadcrumb">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="<?= base_url() ?>#about">Services</a></li>
                    <li class="active">Endurance Test</li>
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
                        <h2>Endurance Testing Solutions</h2>
                    </div>
                    <div class="col-lg-12">
                        <p>
                            We deliver advanced endurance testing software solutions designed to ensure the long-term reliability and performance of your products and systems. Our team develops powerful, comprehensive applications that simulate prolonged and demanding operating conditions, helping businesses across industries maintain high quality standards, minimize failures, and consistently exceed customer expectations. </p>
                    </div>
                </div>
                <!-- C:\xampp\htdocs\CodeIginoter\public\assets\ram\sidepage\endurance.webp -->
                <?= view('service-image', ['imageSrc' => 'assets/ram/sidepage/endurance.webp', 'imageAlt' => 'Endurance Test']) ?>

                <div class="expertise-area default-padding-top" id="expertise">
                    <div class="site-heading text-center" style="margin-bottom: 40px;">
                        <h4>Our Expertise</h4>
                        <h2>Delivering solutions that drive efficiency and innovation</h2>
                    </div>
                    <div class="values-items-container expertise-items-container">
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-code-branch"></i>
                            </div>
                            <h4>Endurance Testing Software Development</h4>
                            <p>Crafting robust software solutions to validate long-term product performance.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-desktop"></i>
                            </div>
                            <h4>Simulation & Test Environments</h4>
                            <p>Creating realistic test environments to replicate real-world operating conditions.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Performance Monitoring & Analysis</h4>
                            <p>Monitoring system behavior and analyzing performance to identify improvements.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-server"></i>
                            </div>
                            <h4>Scalability & Load Testing</h4>
                            <p>Ensuring systems perform efficiently under varying loads and growth demands.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h4>Test Automation & Scripting</h4>
                            <p>Implementing automated testing solutions to enhance accuracy, efficiency, and repeatability.</p>
                        </div>
                        <!-- End Single Item -->
                    </div>
                </div>

            </div>
            <!-- End Services Content -->

            <!-- Services Sidebar -->
            <div class="col-lg-4 services-sidebar">

                <?= view('layout/sidebar', ['activeService' => 'endurance-test']) ?>

            </div>
            <!-- End Services Sidebar -->
        </div>
    </div>
</div>
<!-- End Services Single -->

<?= $this->include('layout/footer') ?>