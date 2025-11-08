<?php
function vallium_enqueue_styles() {
    wp_enqueue_style('vallium-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'vallium_enqueue_styles');

function vallium_theme_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'vallium_theme_setup');
?>
