<?php // (C) Copyright Bobbing Wide 2015

/**
 * genesis-hms functions
 */
 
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

//* Add support for 4-column footer widgets
add_theme_support( 'genesis-footer-widgets', 4 );

add_filter( 'genesis_footer_creds_text', "hms_footer_creds_text" );


function hms_footer_creds_text( $text ) {
	$text = "[bw_follow_me theme=gener]";
	$text .= "<br />";
  $text .= "[bw_copyright]";
	$text .= "<br />";
	$text .= "[bw_wpadmin]"; 
  return( $text );
}
