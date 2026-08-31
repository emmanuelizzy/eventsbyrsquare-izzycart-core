<?php

if( ! class_exists('ICoreReusableWidget') ) {

    class ICoreReusableWidget extends WP_Widget
    {
        /* Widget defaults */
        public static $widget_defaults = array();

        public function __construct() {
            parent::__construct(
                'icore_reuseables',
                esc_html__('iCore Reusable Block', 'eventsbyrsquare-core'),
                array('description' => esc_html__('Display iCore reuseable.', 'eventsbyrsquare-core'))
            );

            self::$widget_defaults = array(
                'title'         => esc_html__('Reuseable', 'eventsbyrsquare-core'),
                'block'         => '',
                'show_title'    => true,
            );
        }

        /**
         * Front-end display of widget
         *
         * @param array $args
         * @param array $instance
         * @return string
         */
        public function widget($args, $instance)
        {
            extract( $args );

		    $instance = wp_parse_args( (array) $instance, self::$widget_defaults );

            // /* Our variables from the widget settings. */
		    $title = apply_filters( 'widget_title', $instance['title'] );
            $blockIsEmpty = empty( $instance['block'] ) ? true : false;

            $randId = uniqid(mt_rand(10000, 99999));
            $dynamic_id = "icore-reuseable-block-widget-{$randId}";

            echo $before_widget;

            if ($title && boolval($instance['show_title'])) {
                echo $before_title . esc_html( $title ) . $after_title;
            }

            if ( !$blockIsEmpty ) {
                $blockId = intval($instance['block']);
                $blockData = get_post($blockId);
                $shortcodeContent = $blockData->post_content;

                $shortcodeStyling = get_post_meta($blockId, '_wpb_shortcodes_custom_css', true);
                $postStyling = get_post_meta($blockId, '_wpb_post_custom_css', true);
                $styling = "{$shortcodeStyling}{$postStyling}";

                ob_start();
                ?>
                <div class="izzycart-reuseable-block-widget">
                    <?php if( !empty($styling) ) : ?>
                        <style type="text/css" id="<?php echo $dynamic_id; ?>-styling"><?php echo $styling; ?></style>
                    <?php endif; ?>
                    <div class="izzycart-reuseable-block-widget__inner"><?php echo do_shortcode($shortcodeContent); ?></div>
                </div>
                <?php
                echo ob_get_clean();
            }

            echo $after_widget;
        }

        /**
         * Back-end widget form
         *
         * @param array $instance
         */
        public function form($instance)
        {
            /* Set up some default widget settings. */
		    $instance = wp_parse_args( (array) $instance, self::$widget_defaults );

            $irBlocks = $this->getPostTypeOptions();

            ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _ex('Title:', 'widget', 'eventsbyrsquare-core'); ?></label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($instance['title']); ?>">
            </p>
            <p>
                <label for="<?php echo $this->get_field_id( 'block' ); ?>"><?php _ex( 'Select block:', 'widget', 'eventsbyrsquare-core' ); ?></label>
				<select id="<?php echo $this->get_field_id( 'block' ); ?>" name="<?php echo $this->get_field_name( 'block' ); ?>">
					<option value=""><?php _e( '&mdash; Select &mdash;' ); ?></option>
					<?php foreach ( $irBlocks as $blockName => $blockId ) : ?>
						<option value="<?php echo esc_attr( $blockId ); ?>" <?php selected( $instance['block'], $blockId ); ?>>
							<?php echo esc_html( $blockName ); ?>
						</option>
					<?php endforeach; ?>
				</select>
            </p>
            <p>
                <label for="<?php echo $this->get_field_id( 'show_title' ); ?>"><?php _ex('Show widget title', 'widget', 'eventsbyrsquare-core'); ?></label>
                <input type="checkbox" id="<?php echo $this->get_field_id( 'show_title' ); ?>" name="<?php echo $this->get_field_name( 'show_title' ); ?>" value="1" <?php checked($instance['show_title']); ?> />
            </p>
            <?php
        }

        /**
         * Update the widget settings
         *
         * @param array $newInstance
         * @param array $oldInstance
         * @return array
         */
        public function update($newInstance, $oldInstance) : array
        {
            $instance = array();

            $instance['title'] = (!empty($newInstance['title'])) ? sanitize_text_field($newInstance['title']) : '';
            $instance['block'] = (!empty($newInstance['block'])) ? esc_attr($newInstance['block']) : '';
            $instance['show_title'] = absint($newInstance['show_title']);

            return $instance;
        }

        /**
         * Get all reuseable block for dropdown options
         *
         * @return array
         */
        private function getPostTypeOptions() : array
        {
            $options = array();
            $args = array(
                'post_type'         => 'icore_reuseable',
                'posts_per_page'    => -1,
                'post_status'       => 'publish'
            );

            $custom_posts = get_posts($args);
            if (!empty($custom_posts)) {
                foreach ($custom_posts as $post) {
                    $options[$post->post_title] = $post->ID;
                }
            }

            return $options;
        }
    }

}

add_action( 'widgets_init', '_register_reusable_widget' );
function _register_reusable_widget() {
    register_widget('ICoreReusableWidget');
}