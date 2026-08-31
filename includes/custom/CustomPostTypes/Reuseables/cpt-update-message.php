<?php
/**
 * Torino Quiz
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) )
	exit;



/**
 * Participant-specific update messages.
 *
 * @see /wp-admin/edit-form-advanced.php
 *
 * @param array $messages Existing post update messages.
 * @return array Amended post update messages with new CPT update messages.
 */
function icore_reuseable_updated_page_messages( $messages ) {
    $post             = get_post();
    $post_type        = get_post_type( $post );
    $post_type_object = get_post_type_object( $post_type );

    $messages['icore_reuseable'] = array(
        0  => '', // Unused. Messages start at index 1.
        1  => __( 'Reuseable updated.', 'eventsbyrsquare-core' ),
        2  => __( 'Custom field updated.', 'eventsbyrsquare-core' ),
        3  => __( 'Custom field deleted.', 'eventsbyrsquare-core' ),
        4  => __( 'Reuseable updated.', 'eventsbyrsquare-core' ),
        /* translators: %s: date and time of the revision */
        5  => isset( $_GET['revision'] ) ? sprintf( __( 'Reuseable restored to revision from %s', 'eventsbyrsquare-core' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
        6  => __( 'Reuseable published.', 'eventsbyrsquare-core' ),
        7  => __( 'Reuseable saved.', 'eventsbyrsquare-core' ),
        8  => __( 'Reuseable submitted.', 'eventsbyrsquare-core' ),
        9  => sprintf(
            __( 'Reuseable scheduled for: <strong>%1$s</strong>.', 'eventsbyrsquare-core' ),
            // translators: Publish box date format, see http://php.net/date
            date_i18n( __( 'M j, Y @ G:i', 'eventsbyrsquare-core' ), strtotime( $post->post_date ) )
        ),
        10 => __( 'Reuseable draft updated.', 'eventsbyrsquare-core' ),
    );

    if ( $post_type_object->publicly_queryable ) {
        $permalink = get_permalink( $post->ID );

        $view_link = sprintf( '&nbsp;<a href="%s">%s</a>', esc_url( $permalink ), __( 'View Popup', 'eventsbyrsquare-core' ) );
        $messages['icore_reuseable'][1] .= $view_link;
        $messages['icore_reuseable'][6] .= $view_link;
        $messages['icore_reuseable'][9] .= $view_link;

        $preview_permalink = add_query_arg( 'preview', 'true', $permalink );
        $preview_link      = sprintf( '<a target="_blank" href="%s">%s</a>', esc_url( $preview_permalink ), __( 'Preview Reuseable', 'eventsbyrsquare-core' ) );
        $messages[ 'icore_reuseable' ][8] .= $preview_link;
        $messages[ 'icore_reuseable' ][10] .= $preview_link;
    }

    return $messages;
}

add_filter( 'post_updated_messages', 'icore_reuseable_updated_page_messages' );