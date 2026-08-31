<?php

if( ! class_exists('RPayOwlCarouselContainer') ) {

    class RPayOwlCarouselContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'items'                     => '1',
                'slide_by'                  => '1',
                'margin'                    => '0',
                'loop'                      => '_yes',
                'center'                    => '',
                'stage_padding'             => '0',
                'enable_dots'               => '_yes',
                'dots_each'                 => '',
                'enable_rtl'                => '',
                'mouse_drag'                => '_yes',
                'touch_drag'                => '_yes',
                'pull_drag'                 => '_yes',
                'free_drag'                 => '',
                'rewind'                    => '_yes',
                'auto_width'                => '',
                'lazyload'                  => '',
                'lazyload_eager'            => '0',
                'autoplay'                  => '',
                'autoplay_timeout'          => '5000',
                'autoplay_hover_pause'      => '',
                'autoplay_speed'            => '500',
                'slide_transition'          => 'linear',
                'smart_speed'               => '250',

                'r_slide_to_show_large'     => '3',
                'r_slide_to_scroll_large'   => '3',
                'r_slide_to_show_medium'    => '2',
                'r_slide_to_scroll_medium'  => '2',
                'r_slide_to_show_small'     => '1',
                'r_slide_to_scroll_small'   => '1',

                'dot_arrow_color'           => '#00AFFF',
                'carousel_keyname'          => 'general',
                'max_width'                 => '100%',
                'section_id'                => '',
                'extracss'                  => '',

                'enable_amination'          => '',
                'animate_in'                => '',
                'animate_out'               => '',

                'css'                       => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'rpay_owl_carousel_container';
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_register_style(
                "{$this->prefix}-owlcarousel-css",
                IzzycartCore()->plugin_url() . 'lib/owlcarousel/css/owl.carousel.min.css',
                array(),
                '2.3.4',
                "all"
            );

            wp_register_style(
                "{$this->prefix}-owlcarousel-theme-css",
                IzzycartCore()->plugin_url() . 'lib/owlcarousel/css/owl.theme.default.min.css',
                array("{$this->prefix}-owlcarousel-css"),
                '2.3.4',
                "all"
            );

            wp_register_script(
                "{$this->prefix}-owlcarousel-js",
                IzzycartCore()->plugin_url() . 'lib/owlcarousel/owl.carousel.min.js',
                array('jquery'),
                '2.3.4',
                false
            );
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
                'name'          => __( 'RPay Owl Carousel', 'eventsbyrsquare-core' ),
                'description'   => 'Carousel anything',
                'as_parent'     => [
                    'except' => "{$this->shortcodeName}"
                ], // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'        => array(
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to show', 'eventsbyrsquare-core' ),
                        'param_name' => 'items',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item",
                        "description" => __( 'Number of item to show at once. Default is 1 (min is 1 and max is 6)', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to Scroll', 'eventsbyrsquare-core' ),
                        'param_name' => 'slide_by',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item",
                        "description" => __( "Navigation slide by x. 'page' string can be set to slide by page. Default is 1 (min is 1 and max is 6). {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'Item margin right size', 'eventsbyrsquare-core' ),
                        'param_name' => 'margin',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 100,
                        "suffix"    => "px",
                        "description" => __( 'margin-right(px) on item.', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Infinite Loop', 'eventsbyrsquare-core' ),
                        'param_name' => 'loop',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( 'Infinity loop. Duplicate last and first items to get loop illusion.', 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Centered Mode?', 'eventsbyrsquare-core' ),
                        'param_name' => 'center',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( 'Enable centered mode', 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'Stage Padding', 'eventsbyrsquare-core' ),
                        'param_name' => 'stage_padding',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 0,
                        "min" => 1,
                        "max" => 100,
                        "suffix"    => "px",
                        "dependency" => array(
                            "element" => "center",
                            "value" => array("_yes")
                         ),
                        "description" => __( 'Enter center padding', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Enable Dots', 'eventsbyrsquare-core' ),
                        'param_name' => 'enable_dots',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( 'Enable dots navigation for slider/carousel', 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Dots Each Item?', 'eventsbyrsquare-core' ),
                        'param_name' => 'dots_each',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Show dots each x item. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Right to Left Carousel?', 'eventsbyrsquare-core' ),
                        'param_name' => 'enable_rtl',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( 'Enable RTL', 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Enable Mouse Drag', 'eventsbyrsquare-core' ),
                        'param_name' => 'mouse_drag',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( "Mouse drag enabled. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Enable Touch Drag', 'eventsbyrsquare-core' ),
                        'param_name' => 'touch_drag',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( "Touch drag enabled. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Enable Pull Drag', 'eventsbyrsquare-core' ),
                        'param_name' => 'pull_drag',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( "Stage pull to edge. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Enable Free Drag', 'eventsbyrsquare-core' ),
                        'param_name' => 'free_drag',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Item pull to edge. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Rewind to start?', 'eventsbyrsquare-core' ),
                        'param_name' => 'rewind',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( "Go backwards when the boundary has reached. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Auto Width', 'eventsbyrsquare-core' ),
                        'param_name' => 'auto_width',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Set non grid content. Try using width style on divs. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Lazyload image item', 'eventsbyrsquare-core' ),
                        'param_name' => 'lazyload',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Lazy load images. data-src and data-src-retina for highres. Also load images into background inline style if element is not <img>. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'LazyLoad Eager', 'eventsbyrsquare-core' ),
                        'param_name' => 'lazyload_eager',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 0,
                        "min" => 1,
                        "max" => 100,
                        "suffix"    => "px",
                        "dependency" => array(
                            "element" => "lazyload",
                            "value" => array("_yes")
                         ),
                        "description" => __( "Eagerly pre-loads images to the right (and left when loop is enabled) based on how many items you want to preload. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Autoplay carousel', 'eventsbyrsquare-core' ),
                        'param_name' => 'autoplay',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Autoplay carousel. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'Autoplay Timeout', 'eventsbyrsquare-core' ),
                        'param_name' => 'autoplay_timeout',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 5000,
                        "min" => 100,
                        "max" => 10000,
                        "suffix"    => "",
                        "dependency" => array(
                            "element" => "autoplay",
                            "value" => array("_yes")
                        ),
                        "description" => __( "Autoplay interval timeout. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Pause On Hover', 'eventsbyrsquare-core' ),
                        'param_name' => 'autoplay_hover_pause',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "dependency" => array(
                            "element" => "autoplay",
                            "value" => array("_yes")
                        ),
                        "description" => __( "Pause carousel when you hover?.", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'Autoplay Speed', 'eventsbyrsquare-core' ),
                        'param_name' => 'autoplay_speed',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 500,
                        "min" => 100,
                        "max" => 5000,
                        "suffix"    => "",
                        "dependency" => array(
                            "element" => "autoplay",
                            "value" => array("_yes")
                        ),
                        "description" => __( "Autoplay speed. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Slide Transition', 'eventsbyrsquare-core' ),
                        'param_name' => 'slide_transition',
                        'group' => __('General', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                        "value" => array (
                           __( 'Linear', 'eventsbyrsquare-core' )         => 'linear',
                           __( 'Ease', 'eventsbyrsquare-core' )           => 'ease',
                           __( 'Ease In', 'eventsbyrsquare-core' )        => 'ease_in',
                           __( 'Ease Out', 'eventsbyrsquare-core' )       => 'ease_out',
                           __( 'Ease In Out', 'eventsbyrsquare-core' )    => 'ease_in_out',
                        ),
                        'std' => 'linear',
                        'description' => __( "CSS3 easing. Default is Linear. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'Autoplay Speed', 'eventsbyrsquare-core' ),
                        'param_name' => 'smart_speed',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 250,
                        "min" => 100,
                        "max" => 5000,
                        "suffix"    => "",
                        "description" => __( "Speed Calculate. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),


                    /**
                     * RESPONSIVENESS
                     */
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to show ( Large Screen )', 'eventsbyrsquare-core' ),
                        'param_name' => 'r_slide_to_show_large',
                        'admin_label' => false,
                        'group' => __('Responsiveness', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item(s)",
                        "description" => __( "Number of item to show at once. Default is 1 (min is 1 and max is 6). For large screen breakpoint of 1025. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to Scroll ( Large Screen )', 'eventsbyrsquare-core' ),
                        'param_name' => 'r_slide_to_scroll_large',
                        'admin_label' => false,
                        'group' => __('Responsiveness', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item(s)",
                        "description" => __( "Number of item to scroll at once. Default is 1 (min is 1 and max is 6). For large screen breakpoint of 1025. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to show ( Medium Screen )', 'eventsbyrsquare-core' ),
                        'param_name' => 'r_slide_to_show_medium',
                        'admin_label' => false,
                        'group' => __('Responsiveness', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item(s)",
                        "description" => __( 'Number of item to show at once. Default is 1 (min is 1 and max is 6). For large screen breakpoint of 900', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to scroll ( Medium Screen )', 'eventsbyrsquare-core' ),
                        'param_name' => 'r_slide_to_scroll_medium',
                        'admin_label' => false,
                        'group' => __('Responsiveness', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item(s)",
                        "description" => __( 'Number of item to scroll at once. Default is 1 (min is 1 and max is 6). For large screen breakpoint of 900', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to show ( Smaill screen )', 'eventsbyrsquare-core' ),
                        'param_name' => 'r_slide_to_show_small',
                        'admin_label' => false,
                        'group' => __('Responsiveness', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item(s)",
                        "description" => __( 'Number of item to show at once. Default is 1 (min is 1 and max is 6). For large screen breakpoint of 568', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'number',
                        'class' => '',
                        'heading' => __( 'No. of items to scroll ( Smaill screen )', 'eventsbyrsquare-core' ),
                        'param_name' => 'r_slide_to_scroll_small',
                        'admin_label' => false,
                        'group' => __('Responsiveness', 'eventsbyrsquare-core'),
                        "value" => 1,
                        "min" => 1,
                        "max" => 6,
                        "suffix"    => "item(s)",
                        "description" => __( 'Number of item to scroll at once. Default is 1 (min is 1 and max is 6). For large screen breakpoint of 568', 'eventsbyrsquare-core' )
                    ),


                    /**
                     * STYLING
                     */
                    array(
                        'type' => 'colorpicker',
                        'class' => '',
                        'heading' => __( 'Dot & Arrow Color', 'eventsbyrsquare-core' ),
                        'param_name' => 'dot_arrow_color',
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                        'admin_label' => false,
                        "value" => '#00AFFF',
                        "dependency" => array(
                            "element" => array("enable_dots", "enable_arrow"),
                            "value" => array("_yes")
                         ),
                        'description' => __( "Dot and Arrow Color. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        "type"          => "textfield",
                        "class"         => "",
                        "heading"       => __( "Carousel Key Name", 'eventsbyrsquare-core' ),
                        "param_name"    => "carousel_keyname",
                        'admin_label'   => true,
                        'value'         => 'general',
                        'group'         => __('Styling', 'eventsbyrsquare-core'),
                        "description"   => __( "Enter the carousel key name, this is used to compile css class name. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        "type"          => "textfield",
                        "class"         => "",
                        "heading"       => __( "Max. Width", 'eventsbyrsquare-core' ),
                        "param_name"    => "max_width",
                        'admin_label'   => true,
                        'value'         => '100%',
                        'group'         => __('Styling', 'eventsbyrsquare-core'),
                        "description"   => __( "Enter the maximum width for this carousel container. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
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
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Enable Animation', 'eventsbyrsquare-core' ),
                        'param_name' => 'enable_amination',
                        'admin_label' => false,
                        'group' => __('Animation', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Enable Animation.", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type'       => 'animator',
                        'class'      => '',
                        'heading'    => __( 'Animate In', 'ultimate_vc' ),
                        'group'      => __('Animation', 'eventsbyrsquare-core'),
                        'param_name' => 'animate_in',
                        'value'      => '',
                        "dependency" => array(
                            "element" => "enable_amination",
                            "value" => array("_yes")
                        ),
                    ),
                    array(
                        'type'       => 'animator',
                        'class'      => '',
                        'heading'    => __( 'Animate Out', 'ultimate_vc' ),
                        'param_name' => 'animate_out',
                        'group'      => __('Animation', 'eventsbyrsquare-core'),
                        'value'      => '',
                        "dependency" => array(
                            "element" => "enable_amination",
                            "value" => array("_yes")
                        ),
                    ),


                    /**
                     * DESIGN EDITOR
                     */
                    array(
                        'type' => 'css_editor',
                        'heading' => __( 'CSS', 'eventsbyrsquare-core' ),
                        'param_name' => 'css',
                        'group' => __( 'Design options', 'eventsbyrsquare-core' ),
                    ),
                ),
                'js_view' => 'VcColumnView'
            ]);
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $dynamic_id = "sendmunk-owlcarousel-container-{$this->helper->uniqueId()}";

            if ($section_id) {
                $dynamic_id = $section_id;
            }

            $css_class = $this->getShortcodeCssClass($css, $atts);

            $options = array();
            $isRTL = false;

            $options['items']   = $this->helper->toNumber($items);
            $options['slideBy'] = $this->helper->toNumber($slide_by);
            $options['margin']  = $this->helper->toNumber($margin);

            if ( $this->helper->isOptionChecked($loop) ) {
                $options['loop'] = $this->helper->toBoolean($loop);
            }

            if ( $this->helper->isOptionChecked($center) ) {
                $options['center'] = $this->helper->toBoolean($center);
            }

            $options['stagePadding']  = $this->helper->toNumber($stage_padding);

            if ( $this->helper->isOptionChecked($enable_dots) ) {
                $options['dots'] = $this->helper->toBoolean($enable_dots);
            }

            if ( $this->helper->isOptionChecked($dots_each) ) {
                $options['dotsEach'] = $this->helper->toBoolean($dots_each);
            }

            if ( $this->helper->isOptionChecked($enable_rtl) ) {
                $isRTL = true;
            }

            if ( $this->helper->isOptionChecked($mouse_drag) ) {
                $options['mouseDrag'] = $this->helper->toBoolean($mouse_drag);
            }

            if ( $this->helper->isOptionChecked($touch_drag) ) {
                $options['touchDrag'] = $this->helper->toBoolean($touch_drag);
            }

            if ( $this->helper->isOptionChecked($pull_drag) ) {
                $options['pullDrag'] = $this->helper->toBoolean($pull_drag);
            }

            if ( $this->helper->isOptionChecked($free_drag) ) {
                $options['freeDrag'] = $this->helper->toBoolean($free_drag);
            }

            if ( $this->helper->isOptionChecked($rewind) ) {
                $options['rewind'] = $this->helper->toBoolean($rewind);
            }

            if ( $this->helper->isOptionChecked($auto_width) ) {
                $options['autoWidth'] = $this->helper->toBoolean($auto_width);
            }

            if ( $this->helper->isOptionChecked($lazyload) ) {
                $options['lazyLoad'] = $this->helper->toBoolean($lazyload);
            }

            $options['lazyLoadEager']  = $this->helper->toNumber($lazyload_eager);

            if ( $this->helper->isOptionChecked($autoplay) ) {
                $options['autoplay'] = $this->helper->toBoolean($autoplay);
            }

            $options['autoplayTimeout']  = $this->helper->toNumber($autoplay_timeout);

            if ( $this->helper->isOptionChecked($autoplay_hover_pause) ) {
                $options['autoplayHoverPause'] = $this->helper->toBoolean($autoplay_hover_pause);
            }

            if ( $this->helper->isOptionChecked($autoplay_hover_pause) ) {
                $options['autoplayHoverPause'] = $this->helper->toBoolean($autoplay_hover_pause);
            }

            $options['autoplaySpeed']       = $this->helper->toNumber($autoplay_speed) > 0 ? $this->helper->toNumber($autoplay_speed) : false;
            $options['slideTransition']     = $slide_transition;
            $options['smartSpeed']          = $this->helper->toNumber($smart_speed);

            $options['responsive']['0']     = array(
                'items'     => $this->helper->toNumber($r_slide_to_show_small),
                'slideBy'   => $this->helper->toNumber($r_slide_to_scroll_small),
            );

            $options['responsive']['600']     = array(
                'items'     => $this->helper->toNumber($r_slide_to_show_medium),
                'slideBy'   => $this->helper->toNumber($r_slide_to_scroll_medium),
            );

            $options['responsive']['1000']     = array(
                'items'     => $this->helper->toNumber($r_slide_to_show_large),
                'slideBy'   => $this->helper->toNumber($r_slide_to_scroll_large),
            );


            if ( $this->helper->isOptionChecked( $enable_amination ) ) {

                if ( ! empty( $animate_in ) ) {
                    $options['animateIn']       = $animate_in;
                }else {
                    $options['animateIn']       = false;
                }

                if ( ! empty( $animate_out ) ) {
                    $options['animateOut']       = $animate_out;
                }else {
                    $options['animateOut']       = false;
                }

            }

            // toJSON
            $options = json_encode($options);

            ob_start();
            ?>

                <div class="smunk-<?php echo $carousel_keyname; ?>-carousel-outter-wrap<?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>" style="max-width: <?php echo $max_width; ?>;visibility: hidden;">
                    <div id="<?php echo $dynamic_id; ?>" class="smunk-<?php echo $carousel_keyname; ?>-slider owl-carousel owl-theme<?php (!empty($extracss)) ? ' '.$extracss : '' ?>">
                        <?php echo do_shortcode($content); ?>
                    </div>
                    <span>
                        <style><?php echo $this->owlCarouselStyling($carousel_keyname, $dot_arrow_color); ?></style>
                        <script><?php echo $this->compileScript($dynamic_id, $options, $thisMTRand, $carousel_keyname); ?></script>
                    </span>
                </div>

            <?php

            return ob_get_clean();
        }

        /**
         * Shortcode Inline Styling
         *
         * @param string $carousel_keyname
         * @param string $dot_arrow_color
         * @return string
         */
        private function owlCarouselStyling($carousel_keyname, $dot_arrow_color)
        {
            ob_start();
            ?>
            .smunk-<?php echo $carousel_keyname; ?>-carousel-outter-wrap {
                margin: 0 auto;
            }
            [class^=smunk-].owl-carousel.owl-carousel.smunk-<?php echo $carousel_keyname; ?>-slider .owl-dots>.owl-dot>span,
            [class^=sendmunk-].owl-carousel.owl-carousel.smunk-<?php echo $carousel_keyname; ?>-slider .owl-dots>.owl-dot>span {
                --dot-size: 10px;
                width: var(--dot-size);
                height: var(--dot-size);
                background: transparent!important;
                border: 1px solid <?php echo $dot_arrow_color; ?>;
                margin: 5px 7px;
                position: relative;
            }
            [class^=smunk-].owl-carousel.owl-carousel.smunk-<?php echo $carousel_keyname; ?>-slider .owl-dots>.owl-dot.active>span,
            [class^=sendmunk-].owl-carousel.owl-carousel.smunk-<?php echo $carousel_keyname; ?>-slider .owl-dots>.owl-dot.active>span {
                background: <?php echo $dot_arrow_color; ?> !important;
            }
            <?php
            return RemedialPaySanitizer::sanitizeCSS(ob_get_clean());
        }

        /**
         * Shortcode inline script
         *
         * @param string $dynamic_id
         * @param array $options
         * @param int $thisMTRand
         * @param string $carousel_keyname
         * @return string
         */
        private function compileScript($dynamic_id, $options, $thisMTRand, $carousel_keyname)
        {
            return RemedialPaySanitizer::sanitizeJS(";(function($){
                var elOptions{$thisMTRand} = JSON.parse('{$options}');
                jQuery('#{$dynamic_id}').owlCarousel(elOptions{$thisMTRand});
                jQuery('.smunk-{$carousel_keyname}-carousel-outter-wrap').css('visibility', 'visible');
            })(jQuery);");
        }
    }

    new RPayOwlCarouselContainer();
}
