<?php
/**
 * Functions and definitions.
 *
 * @link https://nirz.ru/
 *
 * @package Modern Nirz
 */
$themeUrl = get_stylesheet_directory_uri();

/**
 * Setup Theme Functions
 *
 */
if (!function_exists('helart_theme_setup')){
    function helart_theme_setup() {
        
        add_theme_support('automatic-feed-links');
        add_theme_support('post-thumbnails');
        //add_theme_support('menus');
        //add_theme_support('woocommerce');
        add_theme_support('post-formats', array( 'aside', 'image', 'gallery', 'link', 'quote', 'status', 'video', 'audio', 'chat'));
        add_theme_support('html5', array('script', 'style'));

        register_nav_menus(
            array(
                'top_nav_menu' => 'Главное меню',
                'footer_menu' => 'Меню в футере',
            ));
        // load custom walker menu class file
        //require 'includes/class-helart_walker_nav_menu.php';
        //require_once 'includes/posts.php';
    }
}
add_action('after_setup_theme', 'helart_theme_setup');

// add_filter( 'wp_nav_menu_args', 'my_wp_nav_menu_args' );
// function my_wp_nav_menu_args( $args = '' ){
// 	$args['container'] = false;
// 	return $args;
// }

/**
 * Load JavaScript and jQuery files for theme.
 *
 */
function helart_scripts_loader() {
	wp_enqueue_style('site-styles', get_template_directory_uri() . '/css/style.min.css', false, '1.0', 'all');
    wp_register_script( 'jquery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js', array(), NULL, false);
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script('sscripts', get_template_directory_uri() . '/js/script.min.js', array('jquery'), NULL, true);
    //wp_enqueue_script('fbscripts', get_template_directory_uri() . '/js/jquery.fancybox.pack.js', array('jquery'),NULL,true);

}
add_action('wp_enqueue_scripts', 'helart_scripts_loader');





// Delcare Header/Footer compatibility.
define( 'DS_LIVE_COMPOSER_HF', true );
define( 'DS_LIVE_COMPOSER_HF_AUTO', false );

// Content Width ( WP requires it and LC uses is to figure out the wrapper width ).
if ( ! isset( $content_width ) ) {
	$content_width = 1180;
}

if ( ! function_exists( 'lct_theme_setup' ) ) {

	/**
	 * Basic theme setup.
	 */
	function lct_theme_setup() {

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Enable Post Thumbnails ( Featured Image ).
		add_theme_support( 'post-thumbnails' );

		// Enable support for HTML5 markup.
		add_theme_support( 'html5', array( 'comment-list', 'search-form', 'comment-form' ) );
	}
} add_action( 'after_setup_theme', 'lct_theme_setup' );

/**
 * Load JS and CSS files.
 */
function lct_load_scripts() {

	wp_enqueue_style( 'lct-base-style', get_stylesheet_uri(), array(), '1.0' );
	wp_enqueue_script( 'jquery' );

} add_action( 'wp_enqueue_scripts', 'lct_load_scripts' );

if ( ! defined( 'DS_LIVE_COMPOSER_VER' ) ) {

	/**
	 * Admin Notice
	 */
	function lct_notification() {
	?>
		<div class="error">
			<p><?php printf( __( '%sLive Composer%s plugin is %srequired%s and has to be active for this theme to function.', 'lc-blank' ), '<a target="_blank" href="https://wordpress.org/plugins/live-composer-page-builder/">', '</a>', '<strong>', '</strong>' ); ?></p>
		</div>
	<?php }
	add_action( 'admin_notices', 'lct_notification' );
}

/**
 * Proper <title> for header.php - Pass your seperator in header.php. Default: '|'
*/
function lct_title( $sep ) {
	the_title();
	echo ' ' . $sep . ' ';
	bloginfo( 'name ' );
}


/*
 * customize_register 
 */
function helart_customize_register($wp_customize) {
    $wp_customize->add_setting(
        'top_telephone',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'top_telephone_control',
        array(
            'type' => 'text',
            'label' => "Телефон в шапке",
            'section' => 'title_tagline',
            'settings' => 'top_telephone'
        )
    );

    $wp_customize->add_section(
        'site_social_section',
        array(
            'title' => 'Социальные сети',
            'capability' => 'edit_theme_options',
            'description' => "Введите ссылки"
        )
    );
    $wp_customize->add_setting(
        'social_telegram',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'social_telegram_control',
        array(
            'type' => 'text',
            'label' => "Ссылка на Телеграм канал",
            'section' => 'site_social_section',
            'settings' => 'social_telegram'
        )
    );
    $wp_customize->add_setting(
        'social_facebook',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'social_facebook_control',
        array(
            'type' => 'text',
            'label' => "Ссылка на Facebook",
            'section' => 'site_social_section',
            'settings' => 'social_facebook'
        )
    );
    $wp_customize->add_setting(
        'social_vk',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'social_vk_control',
        array(
            'type' => 'text',
            'label' => "Ссылка на ВКонтакте",
            'section' => 'site_social_section',
            'settings' => 'social_vk'
        )
    );
    $wp_customize->add_setting(
        'social_ok',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'social_ok_control',
        array(
            'type' => 'text',
            'label' => "Ссылка на Одноклассники",
            'section' => 'site_social_section',
            'settings' => 'social_ok'
        )
    );
    $wp_customize->add_setting(
        'social_youtube',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'social_youtube_control',
        array(
            'type' => 'text',
            'label' => "Ссылка на Youtube",
            'section' => 'site_social_section',
            'settings' => 'social_youtube'
        )
    );
    $wp_customize->add_setting(
        'social_instagram',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'social_instagram_control',
        array(
            'type' => 'text',
            'label' => "Ссылка на Iinstagram",
            'section' => 'site_social_section',
            'settings' => 'social_instagram'
        )
    );
}
add_action('customize_register', 'helart_customize_register');

/**
 * Define theme's widget areas.
 */
function helart_widgets_init() {
    // register_sidebar(
    //     array(
    //         'name'          => 'Вниз Главной страницы',
    //         'id'            => 'home-footer',
    //         'description'   => 'Нижняя часть главной страницы',
    //         'before_widget' => '',
    //         'after_widget'  => '',
    //         'before_title'  => '<h2>',
    //         'after_title'   => '</h2>'
    //     )
    // );
}
add_action('widgets_init', 'helart_widgets_init');

