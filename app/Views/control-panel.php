<?= $this->include('layout/header') ?>

<!-- Start Breadcrumb ============================================= -->
<div class="breadcrumb-area gradient-bg text-light text-center">
    <!-- Fixed BG -->
    <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/shape/1.png') ?>);"></div>
    <!-- Fixed BG -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h1>Control Panel</h1>
                <ul class="breadcrumb">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="<?= base_url() ?>#about">Services</a></li>
                    <li class="active">Control Panel</li>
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
                        <h2>Control Panel</h2>
                    </div>
                    <div class="col-lg-12">
                        <p>
                            We are specialize in designing and developing advanced control panel solutions for a wide range of industries. Our dedicated team of experts combines technical expertise, innovative design, and cutting-edge technologies to create customized control panel systems that streamline operations, enhance efficiency, and optimize performance.
                        </p>
                    </div>
                    <!-- C:\xampp\htdocs\CodeIginoter\public\assets\ram\sidepage\control paneel.jpg -->
                </div>
                <?= view('service-image', ['imageSrc' => 'assets/ram/sidepage/control paneel.jpg', 'imageAlt' => 'Control Panel']) ?>

                <div class="expertise-area default-padding-top" id="expertise">
                    <div class="site-heading text-center" style="margin-bottom: 40px;">
                        <h4>Our Expertise</h4>
                        <h2>Delivering solutions that drive efficiency and innovation</h2>
                    </div>
                    <div class="values-items-container expertise-items-container">
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-server"></i>
                            </div>
                            <h4>Control Panel Design & Development</h4>
                            <p>Designing and developing reliable control panels tailored for industrial automation systems.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h4>Industrial Automation</h4>
                            <p>Delivering advanced automation solutions to improve efficiency and productivity.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Process Control & Monitoring</h4>
                            <p>Providing real-time monitoring and control to ensure consistent, high-quality operations.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-plug"></i>
                            </div>
                            <h4>Integration & Connectivity</h4>
                            <p>Enabling seamless connectivity between devices, systems, and networks.</p>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="value-item">
                            <div class="icon">
                                <i class="fas fa-expand-arrows-alt"></i>
                            </div>
                            <h4>Customization & Scalability</h4>
                            <p>Offering flexible solutions that adapt and grow with your evolving business needs.</p>
                        </div>
                        <!-- End Single Item -->
                    </div>
                </div>
            </div>

            <!-- End Services Content -->

            <!-- Services Sidebar -->
            <div class="col-lg-4 services-sidebar">
                <?= view('layout/sidebar', ['activeService' => 'control-panel']) ?>
            </div>
            <!-- End Services Sidebar -->
        </div>
    </div>
</div>
<!-- End Services Single -->

<?= $this->include('layout/footer') ?>