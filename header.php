<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
	<link rel="pingback" href="<?php bloginfo('pingback_url') ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
		rel="stylesheet">
	<link rel="icon" type="image/png" href="<?php echo site_icon_url() ?>">
	<?php
	// Meta description: tagline en home; en entradas/páginas el excerpt o el tagline
	$meta_desc = get_bloginfo('description');
	if (is_singular() && has_excerpt()) {
		$meta_desc = get_the_excerpt();
	}
	if (!empty($meta_desc)) {
		echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($meta_desc)) . '">' . "\n";
	}
	?>
	<meta name="theme-color" content="#ec6a03" />
	<meta name="msapplication-navbutton-color" content="#ec6a03" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<div id="page">
		<div id="contenido">