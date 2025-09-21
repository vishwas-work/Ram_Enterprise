<?php
// Data for footer links
$footerServices = [
    'plc-hmi'        => 'PLC & HMI',
    'lab-view'       => 'LabVIEW',
    'control-panel'  => 'Control Panel',
    'endurance-test' => 'Endurance Test',
    'eol'            => 'EOL',
    'iot'            => 'IoT, Python & Industry 4.0',
];
$services_col1 = array_slice($footerServices, 0, 3, true);
$services_col2 = array_slice($footerServices, 3, null, true);

$footerContact = [
    'nashik' => [
        'icon' => 'fas fa-map-marker-alt',
        'label' => 'Nashik (Head Office)',
        'value' => 'Muley I Square, Gangamai Construction, Shop, No. 120, Ambad MIDC, Nashik 422007',
    ],
    'pune' => [
        'icon' => 'fas fa-map-marker-alt',
        'label' => 'Pune',
        'value' => 'Plote No. 165/1/9 Near Bharat Gas, T Block, Pune- 411026',
    ],
    'email' => [
        'icon' => 'fas fa-envelope',
        'label' => 'Email',
        'value' => 'ramenterprises853@gmail.com',
        'link' => 'mailto:ramenterprises853@gmail.com'
    ],
    'phone' => [
        'icon' => 'fas fa-phone-alt',
        'label' => 'Phone',
        'value' => '+91-9623773979',
        'link' => 'tel:+919623773979'
    ],
];
?>
<!-- Star Footer
============================================= -->
<footer class="bg-dark text-light">
    <div class="container">
        <div class="f-items default-padding">
            <div class="row">

                <!-- About Widget -->
                <div class="col-lg-4 col-md-6 item">
                    <div class="f-item about">
                        <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" class="footer-logo">
                        <p>
                            Empowering Industries Through Smart Automation Solutions
                        </p>
                    </div>
                </div>

                <!-- Services Widget -->
                <div class="col-lg-4 col-md-6 item">
                    <div class="f-item link">
                        <h4 class="widget-title">Our Services</h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <ul>
                                    <?php foreach ($services_col1 as $slug => $name) : ?>
                                        <li><a href="<?= base_url($slug) ?>"><?= esc($name) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul>
                                    <?php foreach ($services_col2 as $slug => $name) : ?>
                                        <li><a href="<?= base_url($slug) ?>"><?= esc($name) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Widget -->
                <div class="col-lg-4 col-md-6 item">
                    <div class="f-item contact">
                        <h4 class="widget-title">Contact Us</h4>
                        <div class="address">
                            <ul>
                                <?php foreach ($footerContact as $contact) : ?>
                                    <li>
                                        <div class="icon"><i class="<?= $contact['icon'] ?>"></i></div>
                                        <div class="info">
                                            <strong><?= esc($contact['label']) ?></strong>
                                            <?php if (isset($contact['link'])) : ?>
                                                <a href="<?= esc($contact['link']) ?>"><?= esc($contact['value']) ?></a>
                                            <?php else : ?>
                                                <span><?= esc($contact['value']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; Copyright <?= date('Y') ?> Ram Enterprises. All Rights Reserved</p>
                </div>
                <div class="col-md-6 text-right link">
                    <!-- Optional: Add privacy/terms links here if needed -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Bottom -->
    <!-- Shape -->
    <div class="footer-shape" style="background-image: url(<?= base_url('assets/img/shape/1.svg') ?>);"></div>
    <!-- End Shape -->
</footer> <!-- End Footer-->

<!-- jQuery Frameworks
============================================= -->
<script src="<?= base_url('assets/js/jquery-1.12.4.min.js') ?>"></script>
<script src="<?= base_url('assets/js/popper.min.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/js/equal-height.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.appear.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.magnific-popup.min.js') ?>"></script>
<script src="<?= base_url('assets/js/modernizr.custom.13711.js') ?>"></script>
<script src="<?= base_url('assets/js/owl.carousel.min.js') ?>"></script>
<script src="<?= base_url('assets/js/wow.min.js') ?>"></script>
<script src="<?= base_url('assets/js/progress-bar.min.js') ?>"></script>
<script src="<?= base_url('assets/js/isotope.pkgd.min.js') ?>"></script>
<script src="<?= base_url('assets/js/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?= base_url('assets/js/count-to.js') ?>"></script>
<script src="<?= base_url('assets/js/YTPlayer.min.js') ?>"></script>
<script src="<?= base_url('assets/js/circle-progress.js') ?>"></script>
<script src="<?= base_url('assets/js/bootsnav.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>

<!-- bootstrapValidator JS -->
<script src="<?= base_url('assets/js/bootstrapValidator.js') ?>"></script>
<!-- pnotify JS -->
<script src="<?= base_url('assets/js/pnotify.custom.min.js') ?>"></script>
<!-- Iconify -->
<script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>

<script>
    $(document).ready(function() {
        $('#addForm').bootstrapValidator({
            message: 'This value is not valid',
            fields: {
                name: {
                    validators: {
                        notEmpty: {
                            message: 'Name is required.'
                        }
                    }
                },
                email: {
                    validators: {
                        notEmpty: {
                            message: 'Email Key is required.'
                        }
                    }
                },
                phone: {
                    validators: {
                        notEmpty: {
                            message: 'Phone Key is required.'
                        }
                    }
                },
                comments: {
                    validators: {
                        notEmpty: {
                            message: 'Subject is required.'
                        }
                    }
                }
            }
        });
    });

    $(document).ready(function(e) {
        $('#addForm').on('success.form.bv', function(e) {
            // Prevent form submission
            e.preventDefault();

            var $form = $(e.target);
            var bv = $form.data('bootstrapValidator');

            var submitButton = $('#submit1');
            var originalButtonText = submitButton.html();
            submitButton.prop('disabled', true).html('Sending... <i class="fa fa-spinner fa-spin"></i>');

            $.ajax({
                url: '<?= base_url('contact/send') ?>',
                type: "POST",
                data: $form.serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        new PNotify({
                            title: 'Success!',
                            text: response.message,
                            type: 'success'
                        });
                        bv.resetForm(true);
                    } else {
                        var errorMsg = response.message || 'An unknown error occurred.';
                        if (response.errors) {
                            errorMsg += '<br>' + Object.values(response.errors).join('<br>');
                        }
                        new PNotify({
                            title: 'Error',
                            text: errorMsg,
                            type: 'error'
                        });
                    }
                },
                error: function() {
                    new PNotify({
                        title: 'Error',
                        text: 'A server error occurred. Please try again later.',
                        type: 'error'
                    });
                },
                complete: function() {
                    submitButton.prop('disabled', false).html(originalButtonText);
                }
            });
        });
    });

    $(document).ready(function() {
        var rotatingWords = [
            "Automation",
            "Innovation",
            "Efficiency"
        ];
        var currentWordIndex = 0;
        var wordElement = $('.text-rotator');

        if (wordElement.length) {
            setInterval(function() {
                currentWordIndex = (currentWordIndex + 1) % rotatingWords.length;
                wordElement.fadeOut(300, function() {
                    $(this).text(rotatingWords[currentWordIndex]).fadeIn(300);
                });
            }, 3000); // Change word every 3 seconds
        }
    });
</script>

</body>

</html>