<?php

if( ! class_exists('ICoreReuseableBlock') ) {

    class ICoreReuseableBlock extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'block'         => '',
                'section_id'    => '',
                'extracss'      => '',
                'css'           => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'izzycart_resusable_block';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            // Stop all if VC is not enabled
            if ( !defined( 'WPB_VC_VERSION' ) ) {
                return;
            }

            $this->vcMapper([
                'name'                      => __( 'Reuseable Block', 'eventsbyrsquare-core' ),
                'description'               => 'Use blocks from iCore Reuseable post type',
                'params'                    => array(
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Select Reuseable Block', 'eventsbyrsquare-core' ),
                        'param_name' => 'block',
                        'group' => __('General', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                        "value" => $this->getPostTypeOptions(),
                        'std' => '',
                        'description' => __( "Select the reuseable block to use {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),

                    array(
                        'type' => 'textfield',
                        'class' => '',
                        'heading' => __( 'Section ID', 'eventsbyrsquare-core' ),
                        'param_name' => 'section_id',
                        'admin_label' => false,
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                        "value" => '',
                        "description" => sprintf(__( 'Enter row ID (Note: make sure it is unique and valid according to %1sw3c specification%2s).', 'eventsbyrsquare-core' ), '<a href="http://www.w3schools.com/tags/att_global_id.asp" target="_blank">', '</a>' )
                     ),
                    array(
                        "type" => "textfield",
                        "heading" => __("Extra class name", 'eventsbyrsquare-core'),
                        "param_name" => "extracss",
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                        "description" => __("If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.", 'eventsbyrsquare-core')
                    ),

                    array(
                        'type' => 'css_editor',
                        'heading' => __( 'CSS', 'eventsbyrsquare-core' ),
                        'param_name' => 'css',
                        'group' => __( 'Design options', 'eventsbyrsquare-core' ),
                    ),
                ),
            ]);
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null)
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            if ( !$block || empty($block) ) {
                return;
            }

            $dynamic_id = "icore-reusebale-block-{$this->helper->uniqueId()}";

            $preparedCss = array();

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamic_id = $section_id;
            }

            $css_class = $this->getShortcodeCssClass($css, $atts);

            $blockData = get_post($block);
            $shortcodeContent = $blockData->post_content;

            $shortcodeStyling = get_post_meta($block, '_wpb_shortcodes_custom_css', true);
            $postStyling = get_post_meta($block, '_wpb_post_custom_css', true);
            $styling = "{$shortcodeStyling}{$postStyling}";

            ob_start();
            ?>
            <section id="<?php echo $dynamic_id; ?>" class="izzycart-reuseable-block<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>">
                <?php if( !empty($styling) ) : ?>
                    <style type="text/css" id="<?php echo $dynamic_id; ?>-styling"><?php echo $styling; ?></style>
                <?php endif; ?>
                <?php echo do_shortcode($shortcodeContent); ?>
            </section>
            <?php
            return ob_get_clean();
        }

        /**
         * Get all testimonail taxonomy for dropdown options
         *
         * @return array
         */
        private function getPostTypeOptions() : array
        {
            $options = array();
            $args = array(
                'post_type'         => 'icore_reuseable',
                'posts_per_page'    => -1,
                'post_status'       => 'publish',
                'fields'            => 'ids'
            );

            $custom_posts = get_posts($args);
            if (!empty($custom_posts)) {
                foreach ($custom_posts as $postId) {
                    $options[get_the_title($postId)] = $postId;
                }
            }

            return $options;
        }
    }

    new ICoreReuseableBlock();
}
