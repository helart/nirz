<?php
/**
 * common header template
 */
 global $nirZ_options;
 $phone = '+' . preg_replace('/[^0-9,]/', '', $nirZ_options['header_toptel']);
?><!DOCTYPE html>
<!--[if IE 8]>
<html class="ie ie8" <?php language_attributes(); ?>>
<![endif]-->
<!--[if !(IE 8)  ]><!-->
<html <?php language_attributes(); ?>>
<!--<![endif]-->
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<title><?php wp_title( '|', true, 'right' ); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="HandheldFriendly" content="true" />
<meta http-equiv="imagetoolbar" content="no" />
<meta name="format-detection" content="telephone=no" />
<link rel="profile" href="https://gmpg.org/xfn/11" />
<link rel="icon" href="/favicon.ico" type="image/x-icon">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<link rel="preconnect" href="https://fonts.gstatic.com" />
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Russo+One&display=swap" rel="stylesheet" />
<?php wp_head(); ?>
</head>
<body <?php body_class( ( is_front_page() && $nirZ_options['hide_posts_and_primary_sidebar'] == true ) ? 'hide_posts_and_primary_sidebar' : '' ); ?>>
      <header class="header">
            <div class="container">
              <div class="header__row content-full-width">
                  <div class="header__logo"><a href="/"><img src="<?php bloginfo('template_url'); ?>/img/logo.svg" alt="Nirz"></a></div>
                  <div class="header__phone"><a href="tel:<?php echo $phone; ?>"><?php echo $nirZ_options['header_toptel']; ?></a></div>
                  <div class="header__menu burger"></div>
              </div>
            </div>
        </header>
        <nav class="nav">
          <div class="container" id="cssmenu">
            <ul>
<?php

wp_nav_menu(
  array(
    'theme_location'  => 'top_nav_menu',
    'container'=> false,
    'items_wrap' => '%3$s'
  )
);

?>        </ul>
          </div>
      </nav>
