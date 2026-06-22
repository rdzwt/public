<?php
$heading = get_field('heading');
$select_map = get_field('select_map');
$hotspot_heading = get_field('hotspot_heading', $select_map);

echo '<section class="map-section space-md">
    <div class="container">
        <div class="ms-heading-wrap">';
            if ($heading) {
                echo '<div class="ms-heading">';
                echo '<h2 class="h2">' . wp_kses_post($heading) . '</h2>';
                echo '<h2 class="h2">' . wp_kses_post($hotspot_heading) . '</h2>';
                echo '</div>';
            }
        echo '</div>';
        echo '<div class="ms-hotspot-container">';
            if ($select_map) {
                echo '<div class="ms-hotspot">';
                    echo do_shortcode('[zwt id="' . $select_map . '"]');
                echo '</div>';
            }
        echo '</div>';
    echo '</div>
</section>';