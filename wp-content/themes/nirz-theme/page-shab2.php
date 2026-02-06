<?php
/*
Template Name: Шаблон страницы 2
*/
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php wp_title( '|', true, 'right' ); ?></title>
	<link rel="icon" href="<?php home_url(); ?>/favicon.ico" type="image/x-icon" />
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<link rel="preconnect" href="https://fonts.gstatic.com" />
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Russo+One&display=swap"
		rel="stylesheet" />
	<?php wp_head(); ?>
	<link href="<?php echo $themeUrl; ?>/css/style.min.css" rel="stylesheet" />
</head>

<body
	<?php body_class( ( is_front_page() && $nirZ_options['hide_posts_and_primary_sidebar'] == true ) ? 'hide_posts_and_primary_sidebar' : '' ); ?>>
	<div class="wrapper">
		<div class="content">
			<header class="header">
				<div class="contenier">
					<div class="header__row">
						<div class="header__logo"><a href="/"><img src="<?php echo $themeUrl; ?>/img/logo.svg" alt="Nirz"></a></div>
						<div class="header__phone"><a
								href="tel:<?php echo $phone; ?>"><?php echo $nirZ_options['header_toptel']; ?></a></div>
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
								'theme_location'  => 'top_nav_menu',
								'container'=> false,
								'items_wrap' => '%3$s'
							)
						);?> 
					</ul>
				</div>
			</nav>

			<div class="content_new_page shablon2">
				<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="title_box">
						<div class="contenier">
							<h1 class="entry-title"><?php the_title(); ?></h1>
						</div>
					</div>

					<div class="b1">
						<div class="contenier">
							<?php if(get_field('content_block1')){echo '<div class="content_block1">'.get_field('content_block1').'</div>';} ?>
							<div class="pere_dost d_fl">
								<?php if( have_rows('pere_dost') ):
								while( have_rows('pere_dost') ): the_row();
									$pere_dost_t = get_sub_field('pere_dost_t');?>
										<div class="pere_dost_item">
											<?php echo $pere_dost_t; ?>
										</div>
								<?php endwhile; ?>
								<?php endif; ?>
							</div>
							<?php if(get_field('slogan')){echo '<div class="slogan">'.get_field('slogan').'</div>';} ?>
						</div>
					</div>

					<div class="b2">
						<div class="contenier">
							<?php if(get_field('title_block2')){echo '<div class="bl_title">'.get_field('title_block2').'</div>';} ?>	
						</div>	
						<div class="sostav_sistemy_box">
							<div class="sostav_sistemy contenier d_fl">
								<?php if( have_rows('sostav_sistemy') ):
								while( have_rows('sostav_sistemy') ): the_row();
									$sostav_sistemy_img = get_sub_field('sostav_sistemy_img');
									$sostav_sistemy_link = get_sub_field('sostav_sistemy__link');
									$sostav_sistemy_t = get_sub_field('sostav_sistemy_t');?>
										<?php if ($sostav_sistemy_link) { ?>
											<a href="<?php echo $sostav_sistemy_link; ?>" class="ss_item">
												<div class="sostav_sistemy_img">
													<img src="<?php echo $sostav_sistemy_img['url']; ?>" alt="" />
												</div>
												<div class="sostav_sistemy_t">
													<?php echo $sostav_sistemy_t; ?>
												</div>
											</a>
										<?php } else { ?>
											<div class="ss_item">
												<div class="sostav_sistemy_img">
													<img src="<?php echo $sostav_sistemy_img['url']; ?>" alt="" />
												</div>
												<div class="sostav_sistemy_t">
													<?php echo $sostav_sistemy_t; ?>
												</div>
											</div>				
										<?php } ?>

								<?php endwhile; ?>
								<?php endif; ?>
							</div>
						</div>
						<div class="contenier">
							<?php if(get_field('content_block2')){echo '<div class="content_block2">'.get_field('content_block2').'</div>';} ?>
						</div>
					</div>

					<div class="b3" id="modul">
						<div class="contenier">
							<div class="b3_box">
							<?php if(get_field('title_block3')){echo '<div class="bl_title ro">'.get_field('title_block3').'</div>';} ?>								
								<?php if(get_field('content_block3')){echo '<div class="content_block3">'.get_field('content_block3').'</div>';} ?>
							</div>
						</div>
						<?php if( have_rows('preim_modul') ):
						while( have_rows('preim_modul') ): the_row();
							$preim_modul_t = get_sub_field('preim_modul_t');
							$preim_modul_img = get_sub_field('preim_modul_img');
							$preim_modul_d = get_sub_field('preim_modul_d'); ?>
								<div class="preim_modul_item">
								<div class="contenier">
									<div class="preim_modul_t"><?php echo $preim_modul_t; ?></div>
									<div class="preim_modul_item_box d_fl al_cen">
										<div class="preim_modul_d">
											<?php echo $preim_modul_d; ?>
										</div>
										<div class="preim_modul_img">
											<img src="<?php echo $preim_modul_img['url']; ?>" alt="" />
										</div>		
									</div>
								</div>
								</div>
						<?php endwhile; ?>
						<?php endif; ?>
						<div class="contenier">
							<?php if(get_field('content_block3_2')){echo '<div class="content_block3_2">'.get_field('content_block3_2').'</div>';} ?>
						</div>
					</div>

					<div class="b4" id="shkafy">
						<div class="contenier">
							<?php if(get_field('title_block4')){echo '<div class="bl_title ro">'.get_field('title_block4').'</div>';} ?>					
							<?php if(get_field('content_block4')){echo '<div class="content_block4">'.get_field('content_block4').'</div>';} ?>
						</div>
						<div class="block4_box">
							<div class="contenier">
								<?php $image = get_field('img_block4');
								if( !empty($image) ): ?>
									<div class="img_block4">
										<img src="<?php echo $image['url']; ?>" alt="" />
									</div>
								<?php endif; ?>
							</div>
						</div>
						<div class="contenier">
							<div class="per_block4 d_fl">
								<div class="per_block4_item">
									<?php if(get_field('per1')){ ?>
									<div class="per_item it1" style="height: <?php echo get_field('per1_h'); ?>px;margin-bottom: <?php echo get_field('per1_w'); ?>px"><span>1</span>
										<?php echo get_field('per1');?>
									</div>
									<?php } ?>
									<?php if(get_field('per2')){ ?>
									<div class="per_item it2" style="height: <?php echo get_field('per2_h'); ?>px;margin-bottom: <?php echo get_field('per2_w'); ?>px"><span>2</span>
										<?php echo get_field('per2');?>
									</div>
									<?php } ?>
									<?php if(get_field('per3')){ ?>
									<div class="per_item it3" style="height: <?php echo get_field('per3_h'); ?>px;margin-bottom: <?php echo get_field('per3_w'); ?>px"><span>3</span>
										<?php echo get_field('per3');?>
									</div>
									<?php } ?>
								</div>
								<div class="per_block4_item">
									<?php if(get_field('per4')){ ?>
									<div class="per_item it4" style="height: <?php echo get_field('per4_h'); ?>px;margin-bottom: <?php echo get_field('per4_w'); ?>px"><span>4</span>
										<?php echo get_field('per4');?>
									</div>
									<?php } ?>
									<?php if(get_field('per5')){ ?>
									<div class="per_item it5" style="height: <?php echo get_field('per5_h'); ?>px;margin-bottom: <?php echo get_field('per5_w'); ?>px"><span>5</span>
										<?php echo get_field('per5');?>
									</div>
									<?php } ?>
									<?php if(get_field('per6')){ ?>
									<div class="per_item it6" style="height: <?php echo get_field('per6_h'); ?>px;margin-bottom: <?php echo get_field('per6_w'); ?>px"><span>6</span>
										<?php echo get_field('per6');?>
									</div>
									<?php } ?>
								</div>
							</div>
							<div class="per_item7">
								<?php if(get_field('per7')){echo '<div class="per_item"><span>7</span>'.get_field('per7').'</div>';} ?>
							</div>
						</div>
					</div>				

					<div class="b5">
						<?php if( have_rows('pere_sostav') ):
						while( have_rows('pere_sostav') ): the_row();
							$pere_sostav_t = get_sub_field('pere_sostav_t');
							$pere_sostav_img = get_sub_field('pere_sostav_img');
							$pere_sostav_d = get_sub_field('pere_sostav_d'); 
							$pere_sostav_ya = get_sub_field('pere_sostav_ya');?>
								<div class="pere_sostav_item" id="<?php echo $pere_sostav_ya; ?>">
									<div class="contenier">
										<div class="pere_sostav_t ro"><?php echo $pere_sostav_t; ?></div>
									</div>
									<div class="pere_sostav_item_box">
										<div class="contenier">
											<div class="pere_sostav_item_flex d_fl">
												<div class="pere_sostav_d">
													<?php echo $pere_sostav_d; ?>
												</div>
												<div class="pere_sostav_img">
													<img src="<?php echo $pere_sostav_img['url']; ?>" alt="" />
												</div>
											</div>
										</div>		
									</div>
								</div>
						<?php endwhile; ?>
						<?php endif; ?>
					</div>


				<?php wp_reset_postdata();
				endwhile; ?>
				<?php else : ?>
				<?php endif; ?>
			</div>
			<div class="fform">
				<div class="contenier">
					<div class="fform__row">
						<div class="fform__txt">Сохраните урожай <br />
							и увеличте свой доход!<br /><br />
							Начните менять<br />ситуацию прямо сейчас, <br />
							напишите нам:
						</div>
						<div class="fform_form">
							<?php echo do_shortcode('[contact-form-7 id="1473" title="Форма на главной - Новый дизайн"]'); ?>
							<div class="yellowscr"></div>
						</div>
					</div>
				</div>
			</div>	
		</div>	
	</div>	

<?php get_footer(); ?>