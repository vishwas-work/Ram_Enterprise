<?php
// Set default values for the image source and alt text if they are not provided.
$imageSrc = $imageSrc ?? 'assets/img/placeholder.jpg'; // A default placeholder
$imageAlt = $imageAlt ?? 'Service Image';
$height = $height ?? 'auto';
?>
<div class="service-featured-image">
    <img src="<?= base_url($imageSrc) ?>" alt="<?= esc($imageAlt) ?>" style="height: <?= $height ?>;">
</div>