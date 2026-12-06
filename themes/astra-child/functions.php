<?php

// ======================================
// 1. ENQUEUE CHILD THEME STYLES
// ======================================

function aqib_child_theme_styles() {

    wp_enqueue_style(
        'aqib-child-style',
        get_stylesheet_uri(),
        array('astra-theme-css'),
        '1.0.0'
    );

}

add_action('wp_enqueue_scripts', 'aqib_child_theme_styles');


// ======================================
// 2. ACTION HOOKS
// ======================================


// Action 1: Theme Setup

function aqib_theme_setup() {

    add_theme_support('post-thumbnails');

}

add_action('after_setup_theme', 'aqib_theme_setup');


// Action 2: Register Widget Area

function aqib_register_widgets() {

    register_sidebar(array(
        'name' => 'Custom Footer Widget',
        'id' => 'custom-footer',
        'description' => 'Custom footer widget area',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>'
    ));

}

add_action('widgets_init', 'aqib_register_widgets');


// Action 3: Admin Dashboard Notice

function aqib_admin_notice() {

    echo '<div class="notice notice-success">
    <p>Welcome to Aqib WordPress Development Project!</p>
    </div>';

}

add_action('admin_notices', 'aqib_admin_notice');


// Action 4: Footer Message

function aqib_footer_message() {

    echo '<p style="text-align:center;">
    Developed by Aqib Hussain | WordPress Project
    </p>';

}

add_action('wp_footer', 'aqib_footer_message');


// Action 5: Add Custom Body Class

function aqib_custom_body_class() {

    echo '<style>
    body {
        font-family: Arial, sans-serif;
    }
    </style>';

}

add_action('wp_head', 'aqib_custom_body_class');


// ======================================
// 3. FILTER HOOKS
// ======================================


// Filter 1: Change Excerpt Length

function aqib_excerpt_length($length) {

    return 20;

}

add_filter('excerpt_length', 'aqib_excerpt_length');


// Filter 2: Change Website Title

function aqib_document_title($title) {

    $title['title'] = 'Aqib WordPress Development Project';

    return $title;

}

add_filter('document_title_parts', 'aqib_document_title');


// Filter 3: Add Custom Body Class

function aqib_add_body_class($classes) {

    $classes[] = 'aqib-custom-theme';

    return $classes;

}

add_filter('body_class', 'aqib_add_body_class');


// ======================================
// END OF CUSTOM FUNCTIONS
// ======================================
