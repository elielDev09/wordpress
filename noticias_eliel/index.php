<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css?">
</head>
<body>
    <header>
<   <div class="logo">
        <img src="<?php echo get_template_directory_uri(); ?>./imagenes/logo.jpg" alt="logo">
    </div>
    <nav class="main-nav">
        <ul class="menu">
            <?php
            // Obtiene todas las páginas publicadas, ordenadas por su orden de menú
            $paginas = get_pages(array(
                'sort_column' => 'menu_order',
            ));
            
            // Recorremos todas las páginas
            foreach ($paginas as $pagina) {
                echo '<li><a href="' . get_page_link($pagina->ID) . '">' . $pagina->post_title . '</a></li>';
            }
            ?>
        </ul>
    </nav>
    </header>
    <main>
    <?php
    if (is_page()) {
        while (have_posts()) {
            the_post();
            the_title('<h1>', '</h1>');
            the_content();
        }
    } elseif (have_posts()) {
        while (have_posts()) {
            the_post();
            the_title('<h2><a href="' . get_permalink() . '">', '</a></h2>');
            the_excerpt();
        }
    } else {
        echo '<p>No hay entradas publicadas.</p>';
    }
    ?>

    </main>
    <footer>
        <hr>
        <h3>Redes Sociales</h3>
        <?php wp_nav_menu( array( 'theme_location' => 'redes_sociales' ) ); ?>
        <h3>Politicas</h3>
        <?php wp_nav_menu( array( 'theme_location' => 'politicas' ) ); ?>
    </footer>
</body>
</html>