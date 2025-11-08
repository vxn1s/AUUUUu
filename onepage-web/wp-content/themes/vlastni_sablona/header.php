<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/img/vallium.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@200..900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
    <div class="header-container">
        <div class="logo">
            <a href="#home">
                <img src="<?php echo get_template_directory_uri(); ?>/img/vallium.png" alt="Logo Vallium">
            </a>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="#home">Domů</a></li>
                <li><a href="#about">O nás</a></li>
                <li><a href="#contacts">Kontakt</a></li>
            </ul>
        </nav>
    </div>
</header>
