<?= $this->include('layout/header') ?>

<!-- Start Breadcrumb ============================================= -->
<div class="breadcrumb-area gradient-bg text-light text-center">
    <!-- Fixed BG -->
    <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/shape/1.png') ?>);"></div>
    <!-- Fixed BG -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h1>IoT , Python and Industry 4.0</h1>
                <ul class="breadcrumb">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="<?= base_url() ?>#about">Services</a></li>
                    <li class="active">IoT , Python and Industry 4.0</li>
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
                        <h2>IoT, Python & Industry 4.0 Solutions
                        </h2>
                    </div>
                    <div class="col-lg-12">
                        <p>
                            We deliver cutting-edge IoT, Python, and Industry 4.0 solutions that empower businesses to embrace digital transformation and optimize operations. By leveraging connected technologies, data analytics, and industrial automation, we help organizations unlock new opportunities, enhance efficiency, boost productivity, and drive innovation across diverse industries. </p>
                    </div>
                </div>
                <!-- C:\xampp\htdocs\CodeIginoter\public\assets\ram\sidepage\eot.avif -->
                <?= view('service-image', ['imageSrc' => 'assets/ram/sidepage/eot.avif', 'imageAlt' => 'IoT and Industry 4.0']) ?>

                <div class="expertise-area default-padding-top" id="expertise">
                    <div class="site-heading text-center" style="margin-bottom: 40px;">
                        <h4>Our Expertise</h4>
                        <h2>Delivering solutions that drive efficiency and innovation</h2>
                    </div>
                    <div class="values-items-container expertise-items-container">
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-cubes"></i>
                            </div>
                            <h4>IoT Solution Development</h4>
                            <p>Designing and implementing connected solutions that drive digital transformation and operational efficiency.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-chart-area"></i>
                            </div>
                            <h4>Edge Computing & Data Analytics</h4>
                            <p>Leveraging real-time data processing and analytics to optimize decision-making and performance.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-broadcast-tower"></i>
                            </div>
                            <h4>Connectivity & Communication</h4>
                            <p>Ensuring seamless integration and reliable communication between devices, systems, and networks.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h4>Industrial Automation & Integration</h4>
                            <p>Streamlining processes with advanced automation and system integration solutions.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4>Security & Data Privacy</h4>
                            <p>Implementing robust measures to protect critical data and maintain system integrity across all operations.</p>
                        </div>
                        <!-- End Single Item -->
                    </div>
                </div>

            </div>
            <!-- End Services Content -->

            <!-- Services Sidebar -->
            <div class="col-lg-4 services-sidebar">

                <?= view('layout/sidebar', ['activeService' => 'iot']) ?>

            </div>
            <!-- End Services Sidebar -->
        </div>
    </div>
</div>
<!-- End Services Single -->

<?= $this->include('layout/footer') ?>