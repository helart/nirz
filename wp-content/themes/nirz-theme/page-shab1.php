<?php
/*
Template Name: Шаблон страницы 1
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

			<div class="content_new_page">
				<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="title_box">
						<div class="contenier">
							<h1 class="entry-title"><?php the_title(); ?></h1>
						</div>
					</div>

				
					<div class="bl1">
						<div class="contenier">
							<?php if(get_field('title_b1')){echo '<div class="bl_title">'.get_field('title_b1').'</div>';} ?>
							<div class="repeat_t_img d_fl">
								<?php if( have_rows('repeat_t_img') ):
								while( have_rows('repeat_t_img') ): the_row();
									$repeat_t_img_img = get_sub_field('repeat_t_img_img');
									$repeat_t_img_t = get_sub_field('repeat_t_img_t');?>
										<div class="repeat_t_img_item d_fl al_cen">
											<div class="repeat_t_img_img">
												<img src="<?php echo $repeat_t_img_img['url']; ?>" alt="" />
											</div>
											<div class="repeat_t_img_t">
												<?php echo $repeat_t_img_t; ?>
											</div>
										</div>
								<?php endwhile; ?>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<div class="bl2">
						<div class="contenier">
							<div class="bl2_box d_fl">
								<?php if(get_field('content_bl2')){echo '<div class="content_bl2">'.get_field('content_bl2').'</div>';} ?>
								<?php $image = get_field('img_bl2');
								if( !empty($image) ): ?>
									<div class="img_bl2">
										<img src="<?php echo $image['url']; ?>" alt="" />
									</div>
								<?php endif; ?>

							</div>
						</div>
					</div>

					<div class="bl3">
						<div class="contenier">
							<div class="bl3_box">
							<?php if(get_field('title_b3')){echo '<div class="bl_title">'.get_field('title_b3').'</div>';} ?>								
								<?php if(get_field('content_bl3')){echo '<div class="content_bl3">'.get_field('content_bl3').'</div>';} ?>
							</div>
							<div class="vnimanie_box">
								<div class="v_box_content d_fl">
									<span class="ro greet">Внимание!</span>
									<?php if(get_field('vnimanie_text')){echo '<p>'.get_field('vnimanie_text').'</p>';} ?>
								</div>
							</div>
						</div>
					</div>

					<div class="bl4">
						<div class="contenier">
							<?php if(get_field('title_b4')){echo '<div class="bl_title">'.get_field('title_b4').'</div>';} ?>								
							<div class="bl4_box d_fl al_cen">
								<?php if(get_field('content_bl4')){echo '<div class="content_bl4">'.get_field('content_bl4').'</div>';} ?>
								<?php $image = get_field('img_bl4');
								if( !empty($image) ): ?>
									<div class="img_bl4">
										<img src="<?php echo $image['url']; ?>" alt="" />
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<div class="bl5">
						<div class="contenier">		
							<div class="bl5_box">								
								<?php if(get_field('title_b5')){echo '<div class="bl_title">'.get_field('title_b5').'</div>';} ?>	
								<?php if(get_field('content_bl5')){echo '<div class="content_bl5">'.get_field('content_bl5').'</div>';} ?>
							</div>
							<?php $image = get_field('img_bl5_1');
							if( !empty($image) ): ?>
								<div class="img_bl5_1">
									<img src="<?php echo $image['url']; ?>" alt="" />
								</div>
							<?php endif; ?>	
							<?php $image = get_field('img_bl5_2');
							if( !empty($image) ): ?>
								<div class="img_bl5_2">
									<img src="<?php echo $image['url']; ?>" alt="" />
								</div>
							<?php endif; ?>																
						</div>
					</div>

					<div class="bl6">
						<div class="contenier">	
							<?php if(get_field('title_b6')){echo '<div class="bl_title ro">'.get_field('title_b6').'</div>';} ?>	
							<div class="system_climat d_fl al_cen">
								<?php $image = get_field('img_bl6_1');
								if( !empty($image) ): ?>
									<div class="img_bl6_1 sys_item">
										<img src="<?php echo $image['url']; ?>" alt="" />
									</div>
								<?php endif; ?>	
								<div class="system_climat_box d_fl">									
									<?php $image = get_field('img_bl6_2');
									if( !empty($image) ): ?>
										<div class="img_bl6_2 sys_item">
											<img src="<?php echo $image['url']; ?>" alt="" />
											<?php if(get_field('img_bl6_2_t')){echo '<p>'.get_field('img_bl6_2_t').'</p>';} ?>
										</div>
									<?php endif; ?>	
									<?php $image = get_field('img_bl6_3');
									if( !empty($image) ): ?>
										<div class="img_bl6_3 sys_item">
											<img src="<?php echo $image['url']; ?>" alt="" />
										</div>
									<?php endif; ?>	
									<?php $image = get_field('img_bl6_4');
									if( !empty($image) ): ?>
										<div class="img_bl6_4 sys_item">
											<img src="<?php echo $image['url']; ?>" alt="" />
											<?php if(get_field('img_bl6_4_t')){echo '<p>'.get_field('img_bl6_4_t').'</p>';} ?>
										</div>
									<?php endif; ?>	
									<?php $image = get_field('img_bl6_5');
									if( !empty($image) ): ?>
										<div class="img_bl6_5 sys_item">
											<img src="<?php echo $image['url']; ?>" alt="" />
										</div>
									<?php endif; ?>	
									<?php $image = get_field('img_bl6_6');
									if( !empty($image) ): ?>
										<div class="img_bl6_6 sys_item">
											<img src="<?php echo $image['url']; ?>" alt="" />
											<?php if(get_field('img_bl6_6_t')){echo '<p>'.get_field('img_bl6_6_t').'</p>';} ?>
										</div>
									<?php endif; ?>	
								</div>
							</div>
							<?php if(get_field('content_bl6')){echo '<div class="content_bl6">'.get_field('content_bl6').'</div>';} ?>

						</div>
					</div>

					<div class="bl7">
						<div class="contenier">	
							<?php if(get_field('title_b7')){echo '<div class="bl_title">'.get_field('title_b7').'</div>';} ?>
							<div class="bl7_box d_fl">									
								<div class="bl7_box_c">
									<?php if(get_field('content_bl7')){echo ''.get_field('content_bl7').'';} ?>
								</div>
								<?php $image = get_field('img_bl7');
									if( !empty($image) ): ?>
										<div class="img_bl7">
											<img src="<?php echo $image['url']; ?>" alt="" />
										</div>
									<?php endif; ?>									
							</div>
						</div>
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