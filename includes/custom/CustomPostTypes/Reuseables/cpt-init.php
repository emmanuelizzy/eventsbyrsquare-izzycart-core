<?php
/**
 * Torino Quiz
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) )
	exit;

// require_once( IzzyCore()->plugin_path() . 'vendor/Tax-meta-class/Tax-meta-class.php' );

add_action( 'init', 'registerReuseablesCPT' );

function registerReuseablesCPT()
{
	$labels = array(
        'name'                  => __( 'Reuseables', 'eventsbyrsquare-core' ),
        'singular_name'         => __( 'Reuseable', 'eventsbyrsquare-core' ),
        'menu_name'             => __( 'iCore Reuseable', 'eventsbyrsquare-core' ),
        'name_admin_bar'        => __( 'Reuseables', 'eventsbyrsquare-core' ),
        'add_new'               => __( 'Add New Reuseable', 'eventsbyrsquare-core' ),
        'add_new_item'          => __( 'Add New Reuseable', 'eventsbyrsquare-core' ),
        'new_item'              => __( 'New Reuseable', 'eventsbyrsquare-core' ),
        'edit_item'             => __( 'Edit Reuseable', 'eventsbyrsquare-core' ),
        'view_item'             => __( 'View Reuseable', 'eventsbyrsquare-core' ),
        'all_items'             => __( 'All Reuseables', 'eventsbyrsquare-core' ),
        'search_items'          => __( 'Search Reuseables', 'eventsbyrsquare-core' ),
        'parent_item_colon'     => __( 'Parent Reuseables:', 'eventsbyrsquare-core' ),
        'not_found'             => __( 'No reuseable record found.', 'eventsbyrsquare-core' ),
        'not_found_in_trash'    => __( 'No reuseable record found in Trash.', 'eventsbyrsquare-core' ),
        'featured_image'    	=> __( 'Reuseable Featured Image', 'eventsbyrsquare-core' ),
        'set_featured_image'    => __( 'Set reuseable image', 'eventsbyrsquare-core' ),
        'remove_featured_image' => __( 'Remove reuseable image', 'eventsbyrsquare-core' ),
        'use_featured_image'    => __( 'Use reuseable image', 'eventsbyrsquare-core' ),
        'archives'    			=> __( 'Reuseable archives', 'eventsbyrsquare-core' ),
        'insert_into_item'    	=> __( 'Insert into reuseable', 'eventsbyrsquare-core' ),
        'uploaded_to_this_item' => __( 'Uploaded to this reuseable', 'eventsbyrsquare-core' ),
        'filter_items_list'    	=> __( 'Filter reuseable list', 'eventsbyrsquare-core' ),
        'items_list_navigation' => __( 'Reuseable list navigation', 'eventsbyrsquare-core' ),
        'items_list'    		=> __( 'Reuseable list', 'eventsbyrsquare-core' ),
    );

    $args = array(
        'labels'                => $labels,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'capability_type'       => 'post',
        'hierarchical'          => false,
        'menu_position'         => 2,
        'public'                => true,
        'publicly_queryable'    => false,
        'query_var'             => true,
        'exclude_from_search'   => true,
        'rewrite'               => array( 'slug' => 'reuseables' ),
        'menu_icon'			    => 'dashicons-block-default',
        'supports'              => array( 'title', 'editor', ),
        'has_archive'           => false,
        'hierarchical'          => false,
        'exclude_from_search'   => false
    );

	register_post_type( 'icore_reuseable', $args );
}

/**
 * Require files for the Glossary custom post type
 */
require_once  trailingslashit( dirname(__FILE__) ) . 'helpers.php';
require_once  trailingslashit( dirname(__FILE__) ) . 'cpt-columns.php';
require_once  trailingslashit( dirname(__FILE__) ) . 'cpt-update-message.php';
require_once  trailingslashit( dirname(__FILE__) ) . 'Metaboxes/cpt-metabox.php';

function modify_custom_post_type_args( $args, $post_type ) {
    if ( 'icore_reuseable' === $post_type ) {
        $args['exclude_from_search'] = true;
    }
    return $args;
}
add_filter( 'register_post_type_args', 'modify_custom_post_type_args', 10, 2 );