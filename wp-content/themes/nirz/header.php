<?php
/**
 * This is the template that displays all of the <head> section.
 *
 * @link https://nirz.ru/
 *
 * @package Modern Nirz
 */
global $themeUrl;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php lct_title('|'); ?></title>
	<link rel="icon" href="<?php home_url(); ?>/favicon.ico" type="image/x-icon" />
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<link rel="preconnect" href="https://fonts.gstatic.com" />
   	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Russo+One&display=swap"
      rel="stylesheet" />

	<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
<div class="wrapper">
	<div class="content">
		<header class="header">
            <div class="contenier">
            	<div class="header__row">
                	<div class="header__logo"><a href="/"><img src="<?php echo $themeUrl; ?>/img/logo.svg" alt="Nirz"></a></div>
                	<div class="header__phone">+7 (915) 100 90 67</div>
                	<div class="header__menu burger"></div>
            	</div>
            </div>
        </header>
        <nav class="nav">
        	<div class="contenier" id="cssmenu">
        		<ul>
<?php

wp_nav_menu(
	array(
		'theme_location'	=> 'top_nav_menu',
		'container'=> false,
		'items_wrap' => '%3$s'
	)
);

?>				</ul>
        	</div>
     	</nav>
<?php

if ( function_exists( 'dslc_hf_get_header' ) ) {
	echo dslc_hf_get_header();
}
