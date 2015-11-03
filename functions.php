<?php // (C) Copyright Bobbing Wide 2015


functions_loaded();

/**
 * genesis-hms functions
 */
function functions_loaded() {

	//* Start the engine
	include_once( get_template_directory() . '/lib/init.php' );

	//* Child theme (do not remove)
	define( 'CHILD_THEME_NAME', 'Handmade Studios (genesis-hms)' );
	define( 'CHILD_THEME_URL', 'http://www.bobbingwide.com/oik-themes' );
	define( 'CHILD_THEME_VERSION', '2.2.2' );


	//* Add HTML5 markup structure
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list' ) );

	//* Add viewport meta tag for mobile browsers
	add_theme_support( 'genesis-responsive-viewport' );

	//* Add support for custom background
	add_theme_support( 'custom-background' );

	//* Add support for 5-column footer widgets
	add_theme_support( 'genesis-footer-widgets', 5 );

	add_filter( 'genesis_footer_creds_text', "hms_footer_creds_text" );
	
	///remove_action( 'genesis_after_header', 'genesis_do_subnav' );
	//add_action( 'genesis_before_header', 'genesis_do_subnav' );
	
	add_theme_support( "woocommerce" );
	
	// Add support for structural wraps
	add_theme_support( 'genesis-structural-wraps', array(
	 'header',
		'nav',
	 'subnav',
		'site-inner'
	) );
	
	add_theme_support( 'genesis-connect-woocommerce' );
	add_filter( 'wp_nav_menu_items', 'hms_wp_nav_menu_items', 10, 2 );
	add_filter( "genesis_search_button_text", "hms_search_button_text" );
	add_filter( "genesis_search_text", "hms_search_text" );
	add_filter( 'woocommerce_billing_fields', 'hms_billing_fields', 10, 1 );
 
}

/**
 * Add the search form to the menu
 */
function hms_wp_nav_menu_items( $menu, $args ) {
	if ( 'primary' === $args->theme_location ) {
		$cart = hms_cart();
		$menu .= '<li class="menu-item cart">' . $cart . '</li>';
	}
	if ( 'secondary' === $args->theme_location ) {
		$search = hms_get_search_form();
		$menu  .= '<li class="menu-item right search">' . $search . '</li>';
	}
	
	return( $menu );
}

/**
 * 
 */
function hms_get_search_form() {
	ob_start();
	get_search_form();
	$search = ob_get_clean();
	return( $search );
}
	

/**
 * Filter the text in the search box
 * 
 * {link https://my.studiopress.com/snippets/search-form/}
 */
function hms_search_text( $text ) {
	return( esc_attr( "Search" ) );
}

/**
 * Filter the text in the search button
 */
function hms_search_button_text( $text ) {
	return( esc_attr( "Go" ) );
}

 
/**
 * Implement footer credits 
 */ 
function hms_footer_creds_text( $text ) {
	//$text = "[bw_follow_me theme=gener]";
	//$text .= "<br />";
	$text = "[clear]";
  $text .= "[bw_copyright]";
	$text .= "<br />";
	$text .= "[bw_wpadmin]"; 
  return( $text );
}

/**
 * Return the WooCommerce cart icon/text, count and value
 * 
 * Code taken from https://sridharkatakam.com/adding-cart-icon-number-items-total-cost-nav-menu-using-woocommerce/ 
 * on 2015/10/29
 *
 * Updated to use WC() on 2015/10/29
 * Updated to test for oik-bob-bing-wide, oik and WooCommerce on 31 Oct.
 *
 * @return string HTML link to WooCommerce cart with item count and total if set
 */
function hms_cart() {
	if ( !function_exists( "WC" ) ) {
		return( null );
	}
	if ( function_exists( "oik_require" ) && function_exists( "oik_bob_bing_wide_loaded" ) ) {
		oik_require( "shortcodes/oik-dash.php", "oik-bob-bing-wide" );
		$cart = bw_dash( array( "cart" ) );
	} else {
		$cart = '<span>' . __( 'Cart', 'woocommerce' ) . '</span>'; 
	}
	$wc_cart = WC()->cart;
	$cart_url = $wc_cart->get_cart_url();
	$cart_contents_count = $wc_cart->cart_contents_count;
	if ( $cart_contents_count ) {
		$cart_contents = '<span class="count">' . sprintf( _n( '%d item', '%d items', $cart_contents_count, 'genesis-hms'), $cart_contents_count) . '</span>';
		$cart .= $cart_contents;
	
		$cart_total = $wc_cart->get_cart_total();
		$cart .= $cart_total;
	}
	$cart = retlink( null, $cart_url, $cart, "" );
	return $cart;
}

/**
 * Implement 'woocommerce_billing_fields' filter
 *
 * Make the billing phone field optional
 */ 
function hms_billing_fields( $address_fields ) {
	$address_fields['billing_phone']['required'] = false;
	return $address_fields;
}
	


