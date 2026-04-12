<?php

$logo_url = get_theme_mod('custom_logo');
$logo = wp_get_attachment_image_src($logo_url, 'full');

?>
<header id="my-header" class="my-header">
	<div class="container">
		<div class="logo">
			<?php if ($logo): ?>
				<img src="<?php echo esc_url($logo[0]); ?>" alt="<?php echo get_bloginfo('name'); ?>" class="site-logo">
			<?php else: ?>
				<h1><?php echo get_bloginfo('name'); ?></h1>
			<?php endif; ?>
		</div>
		<nav class="navigation">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'primary',
				'menu_class'     => 'nav-menu',
			));
			?>
		</nav>
	</div>
</header>