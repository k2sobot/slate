<?php
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('slate-style', get_template_directory_uri() . '/style.css', [], '1.0.0');
});

add_theme_support('title-tag');
add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
