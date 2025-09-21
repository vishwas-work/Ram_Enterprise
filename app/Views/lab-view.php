<?= $this->include('layout/header') ?>

<!-- Start Breadcrumb ============================================= -->
<div class="breadcrumb-area gradient-bg text-light text-center">
    <!-- Fixed BG -->
    <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/shape/1.png') ?>);"></div>
    <!-- Fixed BG -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h1>LabVIEW</h1>
                <ul class="breadcrumb">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="<?= base_url() ?>#about">Services</a></li>
                    <li class="active">LabVIEW</li>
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
                        <h2>LabVIEW Solutions </h2>
                    </div>
                    <div class="col-lg-12">
                        <p>
                            At Ram Enterprises, we specialize in delivering advanced solutions for system design, automation, and test & measurement using National Instruments hardware (USB DAQ, cDAQ, cRIO, PXI) and software platforms including LabVIEW, TestStand, and VeriStand. Our experienced LabVIEW developers and engineers craft tailored, high-quality solutions that streamline operations, enhance productivity, and drive success across diverse industries. </p>
                    </div>
                </div>
                <?= view('service-image', ['imageSrc' => 'assets/ram/sidepage/labview.png', 'imageAlt' => 'LabVIEW Development']) ?>

                <div class="expertise-area default-padding-top" id="expertise">
                    <div class="site-heading text-center" style="margin-bottom: 40px;">
                        <h4>Our Expertise</h4>
                        <h2>Delivering solutions that drive efficiency and innovation</h2>
                    </div>
                    <div class="values-items-container expertise-items-container">
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-pencil-ruler"></i>
                            </div>
                            <h4>Custom Application Development</h4>
                            <p>Building tailored software solutions to meet your unique industrial automation needs.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h4>System Integration</h4>
                            <p>Seamlessly connecting hardware and software systems for optimized performance.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-vial"></i>
                            </div>
                            <h4>Test & Measurement Solutions</h4>
                            <p>Designing accurate, reliable, and efficient testing frameworks for quality assurance.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <h4>Instrument Control & Automation</h4>
                            <p>Implementing precise control over instruments and automated processes.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h4>Consulting & Support</h4>
                            <p>Providing expert guidance and technical support to maximize operational efficiency.</p>
                        </div>
                        <!-- End Single Item -->
                    </div>
                </div>

            </div>
            <!-- End Services Content -->

            <!-- Services Sidebar -->
            <div class="col-lg-4 services-sidebar">

                <?= view('layout/sidebar', ['activeService' => 'lab-view']) ?>

                <!-- Industries We Serve section seems specific to LabVIEW, so it's kept here -->
                <div class="col-lg-12 services-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <h2>Industries We Serve:</h2>
                            <p>Our LabVIEW solutions cater to a diverse range of industries, including:</p>
                            <ul>
                                <li>Automotive</li>
                                <li>Aerospace and Defence</li>
                                <li>Manufacturing and Industrial Automation</li>
                                <li>Research and Development</li>
                                <li>Energy and Utilities</li>
                                <li>Education and Academia</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Services Sidebar -->
        </div>
    </div>
</div>
<!-- End Services Single -->

<?= $this->include('layout/footer') ?>