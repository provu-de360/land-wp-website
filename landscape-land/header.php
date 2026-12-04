<!DOCTYPE html><html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head><body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="ld-hd"><div class="ld-wrap">
<?php
$ld_logo_id = (int) get_theme_mod('custom_logo');
$ld_logo_url = $ld_logo_id ? wp_get_attachment_image_url($ld_logo_id, 'full') : '';
?>
<a class="ld-logo" href="<?php echo esc_url(home_url('/')); ?>"><?php if($ld_logo_url): ?><img class="ld-logo-img" src="<?php echo esc_url($ld_logo_url); ?>" alt="Shrey Properties"><?php else: ?><span class="ld-logo-mark" aria-hidden="true">SP</span><?php endif; ?><span class="ld-logo-txt">Shrey Properties<span class="ld-logo-dot">.</span></span></a>
<button class="ld-menu-toggle" id="ldMenuToggle" type="button" aria-controls="ldPrimaryNav" aria-expanded="false" aria-label="Open navigation menu">
  <span></span><span></span><span></span>
</button>
<nav class="ld-nav" id="ldPrimaryNav" aria-label="Primary navigation"><?php if(has_nav_menu('primary')){wp_nav_menu(['theme_location'=>'primary','container'=>false]);}else{ ?>
<ul><li class="<?php echo is_front_page() ? 'ld-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li><li class="<?php echo is_page('our-projects') ? 'ld-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/our-projects')); ?>">Our Projects</a></li><li class="<?php echo is_page('about-us') ? 'ld-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/about-us')); ?>">About Us</a></li><li class="<?php echo is_page('gallery') ? 'ld-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/gallery')); ?>">Gallery</a></li><li class="<?php echo is_page('contact-us') ? 'ld-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/contact-us')); ?>">Contact Us</a></li><li class="<?php echo is_page('blogs') ? 'ld-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/blogs')); ?>">Blogs</a></li></ul><?php } ?></nav>
<a class="ld-btn" href="<?php echo esc_url(home_url('/contact-us')); ?>">Book Site Visit</a>
</div><div class="ld-scroll-track" aria-hidden="true"><div class="ld-scroll-bar" id="ldScrollBar"></div></div></header>
