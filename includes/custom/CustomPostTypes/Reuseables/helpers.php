<?php
/**
* Properties
* @since 1.0.0
*/

if ( ! defined( 'ABSPATH' ) )
exit;

if ( !function_exists('get_reuseables_by_title') ) {
    /**
     * Get reusabled by title
     *
     * @param string $post_title
     * @return \WP_Post
     */
    function get_reuseables_by_title(string $post_title)
    {
        $args = array(
            'post_type'      => 'icore_reuseable',
            'title'          => $post_title,
            'posts_per_page' => 1,
            'post_status'    => 'publish'
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            return $query->posts[0];
        } else {
            return null;
        }
    }
}