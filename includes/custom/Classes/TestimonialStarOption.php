<?php

if( ! class_exists('TestimonialStarOption') ) {

    class TestimonialStarOption
    {
        /**
         * Create a new instance of this class.
         */
        public function __construct()
        {
            add_action('add_meta_boxes', [$this, 'registerMetaBox']);

            add_action('save_post', [$this, 'onSave']);
        }

        /**
         * Register the meta box.
         */
        public function registerMetaBox()
        {
            add_meta_box(
                'star_rating_meta_box',
                __('Star Rating', 'eventsbyrsquare-core'),
                [$this, 'render'],
                'dt_testimonials',
                'side',
                'default'
            );
        }

        /**
         * Render the metabox for selecting testimonial star rating.
         *
         * @param WP_Post $post
         * @return string
         */
        public function render($post)
        {
            $rating = get_post_meta($post->ID, '_star_rating', true);
            $rating = (!empty($rating)) ? $rating : 5;
            ?>
            <label for="star_rating">Star Rating (1-5):</label>
            <select name="star_rating" id="star_rating">
                <?php for ($i = 1; $i <= 5; $i++) : ?>
                    <option value="<?php echo $i; ?>" <?php selected($rating, $i); ?>><?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
            <?php
        }

        /**
         * Handles the saving process of the metabox.
         *
         * @param integer $postId
         * @return void
         */
        public function onSave($postId)
        {
            if ( isset($_POST['star_rating']) ) {
                update_post_meta($postId, '_star_rating', sanitize_text_field($_POST['star_rating']));
            }
        }
    }

    new TestimonialStarOption();

}