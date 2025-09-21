<?php
// Set a default value for $activeService if it's not passed
$activeService = $activeService ?? '';

// Define services for easy management and to reduce repetition
$services = [
    'plc-hmi'        => ['name' => 'PLC & HMI', 'icon' => 'flaticon-chip1'],
    'lab-view'       => ['name' => 'LabVIEW', 'icon' => 'flaticon-labview'],
    'control-panel'  => ['name' => 'Control Panel', 'icon' => 'flaticon-panel'],
    'endurance-test' => ['name' => 'Endurance Test', 'icon' => 'flaticon-stopwatch'],
    'eol'            => ['name' => 'EOL', 'icon' => 'flaticon-quality-control'],
    'iot'            => ['name' => 'IoT, Python & Industry 4.0', 'icon' => 'flaticon-iot'],
];

// Define contact info for easy management
$contactInfo = [
    'nashik' => [
        'icon'   => 'fas fa-map-marker-alt',
        'label'  => 'Nashik (Head Office)',
        'value'  => 'Muley I Square, Gangamai Construction, Shop, No. 120, Ambad MIDC, Nashik 422007',
        'link'   => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Muley I Square, Gangamai Construction, Shop, No. 120, Ambad MIDC, Nashik 422007'),
        'target' => '_blank'
    ],
    'pune' => [
        'icon'   => 'fas fa-map-marker-alt',
        'label'  => 'Pune',
        'value'  => 'Plote No. 165/1/9 Near Bharat Gas, T Block, Pune- 411026',
        'link'   => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Plote No. 165/1/9 Near Bharat Gas, T Block, Pune- 411026'),
        'target' => '_blank'
    ],
    'email' => [
        'icon'  => 'fas fa-envelope',
        'label' => 'Email',
        'value' => 'ramenterprises853@gmail.com',
        'link'  => 'mailto:ramenterprises853@gmail.com'
    ],
    'phone' => [
        'icon'  => 'fas fa-phone',
        'label' => 'Phone',
        'value' => '+91-9623773979',
        'link'  => 'tel:+919623773979'
    ]
];
?>
<aside>
    <!-- Services Widget -->
    <div class="sidebar-item services-widget">
        <h4 class="widget-title">Our Services</h4>
        <div class="services-list">
            <?php foreach ($services as $slug => $service) : ?>
                <a class="<?= ($activeService === $slug) ? 'active' : '' ?>" href="<?= base_url($slug) ?>">
                    <i class="<?= $service['icon'] ?>"></i> <?= esc($service['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Contact Info Widget -->
    <div class="sidebar-item contact-widget">
        <h4 class="widget-title">Contact Info</h4>
        <div class="contact-list">
            <?php foreach ($contactInfo as $item) : ?>
                <div class="contact-item">
                    <div class="icon">
                        <i class="<?= $item['icon'] ?>"></i>
                    </div>
                    <div class="info">
                        <span><?= esc($item['label']) ?></span>
                        <a href="<?= esc($item['link'], 'url') ?>" <?= isset($item['target']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                            <?= esc($item['value']) ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</aside>