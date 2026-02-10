<?php
/**
 * Register navigation menus for the theme
 */
function menus()
{
  register_nav_menus(array(
    'menu_principal' => __('Menu Principal', 'Page'),
    'footer' => __('Links de Footer', 'Page'),
    'redes' => __('Redes Sociales', 'Page'),
    'menu_secundario' => __('Menu Secundario', 'Page')
  ));
}
add_action('init', 'menus');
?>