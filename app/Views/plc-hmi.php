    <?php echo view('layout/header'); ?>

    <div class="breadcrumb-area gradient-bg text-light text-center">
        <!-- Fixed BG -->
        <div class="fixed-bg" style="background-image: url(<?= base_url('assets/img/shape/1.png') ?>);"></div>
        <!-- Fixed BG -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <h1>PLC & HMI</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="<?= base_url() ?>#about">Services</a></li>
                        <li class="active">PLC & HMI</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Services Single ============================================= -->
    <div class="services-single-area default-padding" style="padding-top: 51px;">
        <div class="container">
            <div class="row">

                <div class="col-lg-8 services-single-content" style="text-align: justify; margin-top:20px;">

                    <h2>PLC & HMI Programming Solutions</h2>
                    <p>
                        We specialize in delivering cutting-edge industrial automation and control solutions that empower businesses to streamline operations, enhance efficiency, and achieve greater precision in process management across diverse industries. </p>
                    <?= view('service-image', ['imageSrc' => 'assets/ram/sidepage/plc.webp', 'imageAlt' => 'PLC & HMI']) ?>

                    <div class="expertise-area default-padding-top" id="expertise">
                        <div class="site-heading text-center" style="margin-bottom: 40px;">
                            <h4>Our Expertise</h4>
                            <h2>Comprehensive PLC & HMI Services</h2>
                        </div>
                        <div class="values-items-container expertise-items-container">
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-cogs"></i>
                                </div>
                                <h4>PLC Programming</h4>
                                <p>Custom PLC programs for robust, reliable, and efficient control systems that minimize downtime.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-desktop"></i>
                                </div>
                                <h4>HMI Development</h4>
                                <p>Intuitive, user-friendly HMI interfaces for seamless control and enhanced decision-making.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-microchip"></i>
                                </div>
                                <h4>Mitsubishi PLC</h4>
                                <p>Expert programming for Mitsubishi PLC systems, ensuring optimal performance and integration.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-industry"></i>
                                </div>
                                <h4>Siemens PLC</h4>
                                <p>Specialized programming for the full range of Siemens S7 PLCs (300, 400, 1200, 1500).</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <h4>Allen-Bradley PLC</h4>
                                <p>Proficient in ControlLogix and CompactLogix platforms for complex automation tasks.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-bolt"></i>
                                </div>
                                <h4>Schneider Electric PLC</h4>
                                <p>Developing scalable and efficient solutions using Schneider Electric's PLC hardware.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-code-branch"></i>
                                </div>
                                <h4>CICON, CEMON & RENU</h4>
                                <p>Programming and support for a diverse range of specialized PLC systems.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-tv"></i>
                                </div>
                                <h4>HMI Platforms</h4>
                                <p>Development on major HMI platforms including WinCC, FactoryTalk, and Wonderware.</p>
                            </div>
                            <!-- End Single Item -->
                            <!-- Single Item -->
                            <div class="value-item">
                                <div class="icon">
                                    <i class="fas fa-server"></i>
                                </div>
                                <h4>SCADA Integration</h4>
                                <p>Seamless integration of SCADA systems for comprehensive process monitoring and control.</p>
                            </div>
                            <!-- End Single Item -->
                        </div>
                    </div>

                </div>

                <div class="col-lg-4 services-sidebar">
                    <?= view('layout/sidebar', ['activeService' => 'plc-hmi']) ?>
                </div>

            </div>
        </div>
    </div>
    <!-- End Services Single -->


    <?php echo view('layout/footer'); ?>