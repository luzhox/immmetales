<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));
    add_theme_support('post-thumbnails');
});

// Formato del meta title: "Título de la página : Nombre del sitio"
add_filter('document_title_separator', function () {
    return ':';
});

// Quitar el tagline del <title>; el tagline va solo en meta description
add_filter('document_title_parts', function ($title) {
    unset($title['tagline']);
    return $title;
});
?>