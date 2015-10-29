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
 * Return the WooCommerce cart icon, count and value
 * 
 * Code taken from https://sridharkatakam.com/adding-cart-icon-number-items-total-cost-nav-menu-using-woocommerce/ 
 * on 2015/10/29
 *
 * Updated to use WC() on 
 
 <a class="cart-contents" 
 href="<?php echo WC()->cart->get_cart_url(); ?>" 
 title="<?php _e( 'View your shopping cart' ); ?>">
 <?php echo sprintf (_n( '%d item', '%d items', WC()->cart->cart_contents_count ), WC()->cart->cart_contents_count ); ?> - <?php echo WC()->cart->get_cart_total(); ?>
 </a>
 
 */	
function hms_cart() {

  oik_require( "shortcodes/oik-dash.php", "oik-bob-bing-wide" );

	
	$icon = bw_dash( array( "cart" ) );
	$wc_cart = WC()->cart;
	$cart_url = $wc_cart->get_cart_url();
	
	$cart = $icon;

	$cart_contents_count = $wc_cart->cart_contents_count;
	if ( $cart_contents_count ) {
		$cart_contents = '<span class="count">' . sprintf( _n( '%d item', '%d items', $cart_contents_count, 'genesis-hms'), $cart_contents_count) . '</span>';
		$cart .= $cart_contents;
	
		$cart_total = $wc_cart->get_cart_total();
		$cart .= $cart_total;
	}
	$cart = retlink( null, $cart_url, $cart );
	return $cart;
}

/**	
	//ob_start();
	//global $woocommerce;
	$viewing_cart = __('View your shopping cart', 'your-theme-slug');
	$start_shopping = __('Start shopping', 'your-theme-slug');
	$cart_url = $woocommerce->cart->get_cart_url();
	$shop_page_url = get_permalink( woocommerce_get_page_id( 'shop' ) );
	$cart_contents_count = $woocommerce->cart->cart_contents_count;
	$cart_contents = sprintf(_n('%d item', '%d items', $cart_contents_count, 'your-theme-slug'), $cart_contents_count);
	$cart_total = $woocommerce->cart->get_cart_total();
	// Uncomment the line below to hide nav menu cart item when there are no items in the cart
	// if ( $cart_contents_count > 0 ) {
	if ($cart_contents_count == 0) {
		$menu_item = '<li class="right"><a class="wcmenucart-contents" href="'. $shop_page_url .'" title="'. $start_shopping .'">';
	} else {
		$menu_item = '<li class="right"><a class="wcmenucart-contents" href="'. $cart_url .'" title="'. $viewing_cart .'">';
	}

	$menu_item .= '<i class="fa fa-shopping-cart"></i> ';
  $menu_item .= $cart_contents.' - '. $cart_total;
	$menu_item .= '</a></li>';
	// Uncomment the line below to hide nav menu cart item when there are no items in the cart
	// }
	echo $menu_item;
*/



 
function hms_billing_fields( $address_fields ) {
	$address_fields['billing_phone']['required'] = false;
	return $address_fields;
}
	


