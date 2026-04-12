<?php
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'asek-theme-style',
        get_template_directory_uri() . '/style.min.css',
        [],
        filemtime(get_template_directory() . '/style.min.css')
    );
});
