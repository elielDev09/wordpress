<?php
function noticias_eliel_registrar_menus() {
    register_nav_menus(array(
        'redes_sociales'   => 'Redes Sociales',
        'politicas'  => 'Politicas de privacidad',
    ));
}
add_action('init', 'noticias_eliel_registrar_menus');
?>