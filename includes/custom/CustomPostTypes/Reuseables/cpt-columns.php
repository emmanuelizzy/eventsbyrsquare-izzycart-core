<?php
/**
 * Torino Quiz
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) )
	exit;

//Manage Columns
add_filter( 'manage_icore_reuseable_posts_columns', 'icore_reuseable_column_override_columns');
function icore_reuseable_column_override_columns( $columns )
{
	$newColumns = array();
	$newColumns['cb']                       = 'cb';
	$newColumns['title']                    = 'Title';
	$newColumns['date']                     = 'Date';

	return $newColumns;
}

add_action( 'manage_icore_reuseable_posts_custom_column', function( $column, $post_id ) {
	global $post;

	switch( $column ) {

	}
}, 10, 2);