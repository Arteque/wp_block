<?php

// Register Nav Menu Location
function myblocks_register_nav_menu() {
	register_nav_menu( 'primary', __( 'Primary Menu', 'myblocks' ) );
}
add_action( 'after_setup_theme', 'myblocks_register_nav_menu' );


function myblocks_myheader_block_init() {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
}
add_action( 'init', 'myblocks_myheader_block_init' );

