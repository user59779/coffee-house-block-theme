<?php

function coffee_house_enqueue_styles(): void
{
    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'coffee-house-style',
        get_stylesheet_uri(),
        [],
        $theme_version
    );

    wp_enqueue_style(
        'coffee-house-custom',
        get_theme_file_uri('/assets/css/custom.css'),
        ['coffee-house-style'],
        $theme_version
    );
}

add_action('wp_enqueue_scripts', 'coffee_house_enqueue_styles');
