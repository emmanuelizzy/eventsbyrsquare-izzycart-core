<?php

if( ! class_exists('RPayImageBoxContainer') ) {

    class RPayImageBoxContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'image'             => '',
                'image_2x'          => '',
                'content_position'  => 'top',
                'image_position'    => 'right',
                'background'        => '#FFFFFF',
                'gap'               => 20,
                'border_radius'     => 0,
                'content_area_size' => 536,
                'section_id'        => '',
                'extracss'          => '',
                'css'               => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_imagebox',
                $this->vcAssetUrl('imagebox.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'rpay_image_box_container';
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
                'name'          => __( 'Image Box Container', 'eventsbyrsquare-core' ),
                'description'   => 'Content container with image',
                "as_parent"     => [
                    'except' => "{$this->shortcodeName}"
                ],
                'params'        => [
                    [
                        'type'          => 'attach_image',
                        'class'         => 'icore_attach_image container-image',
                        'holder'        => 'img',
                        'heading'       => __( 'Image', 'eventsbyrsquare-core' ),
                        'param_name'    => 'image',
                        'admin_label'   => false,
                        'group'         => __('General', 'eventsbyrsquare-core'),
                        'description'   => __( 'Upload the logo image', 'eventsbyrsquare-core' )
                    ],
                    [
                        'type'          => 'attach_image',
                        'class'         => '',
                        'heading'       => __( 'Image (Retina)', 'eventsbyrsquare-core' ),
                        'param_name'    => 'image_2x',
                        'admin_label'   => false,
                        'group'         => __('General', 'eventsbyrsquare-core'),
                        'description'   => __( 'Upload the retina logo image. This is usually the x2 of the original image.', 'eventsbyrsquare-core' )
                    ],
                    [
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Content position', 'eventsbyrsquare-core' ),
                        'param_name' => 'content_position',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => [
                            __( 'Top', 'eventsbyrsquare-core' )     => 'top',
                            __( 'Middle', 'eventsbyrsquare-core' )  => 'middle',
                            __( 'Bottom', 'eventsbyrsquare-core' )  => 'bottom',
                        ],
                        'std' => 'top',
                    ],
                    [
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Content position', 'eventsbyrsquare-core' ),
                        'param_name' => 'content_position',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => [
                            __( 'Left', 'eventsbyrsquare-core' )     => 'left',
                            __( 'Right', 'eventsbyrsquare-core' )    => 'right',
                        ],
                        'std' => 'right',
                    ],
                    [
                        'type'          => 'colorpicker',
                        'class'         => '',
                        'heading'       => __( 'Background color', 'eventsbyrsquare-core' ),
                        'param_name'    => 'background',
                        'group'         => __('General', 'eventsbyrsquare-core'),
                        'admin_label'   => false,
                        "value"         => '#FFFFFF',
                    ],
                    [
                        'type' => 'ic_number',
                        'class' => '',
                        'heading' => __( 'Gap size', 'eventsbyrsquare-core' ),
                        'param_name' => 'gap',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 20,
                        "min"   => 0,
                        "max"   => 500,
                        "suffix"    => __( 'px', 'eventsbyrsquare-core' ),
                        'description' => __( 'Set the gap between the content and image', 'eventsbyrsquare-core' )
                    ],
                    [
                        'type' => 'ic_number',
                        'class' => '',
                        'heading' => __( 'Border radius', 'eventsbyrsquare-core' ),
                        'param_name' => 'border_radius',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => 0,
                        "min"   => 0,
                        "max"   => 500,
                        "suffix"    => __( 'px', 'eventsbyrsquare-core' ),
                    ],
                    [
                        'type' => 'ic_number',
                        'class' => '',
                        'heading' => __( 'Content area size', 'eventsbyrsquare-core' ),
                        'param_name' => 'content_area_size',
                        'admin_label' => false,
                        'group' => __('Layout', 'eventsbyrsquare-core'),
                        "value" => 536,
                        "min"   => 100,
                        "max"   => 2000,
                        "suffix"    => __( 'px', 'eventsbyrsquare-core' ),
                    ],

                    [
                        'type' => 'textfield',
                        'class' => '',
                        'heading' => __( 'Section ID', 'eventsbyrsquare-core' ),
                        'param_name' => 'section_id',
                        'admin_label' => false,
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                        "value" => '',
                        "description" => sprintf(__( 'Enter row ID (Note: make sure it is unique and valid according to %1sw3c specification%2s).', 'eventsbyrsquare-core' ), '<a href="http://www.w3schools.com/tags/att_global_id.asp" target="_blank">', '</a>' )
                    ],
                    [
                        "type" => "textfield",
                        "heading" => __("Extra class name", 'eventsbyrsquare-core'),
                        "param_name" => "extracss",
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                        "description" => __("If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.", 'eventsbyrsquare-core')
                    ],

                    [
                        'type' => 'css_editor',
                        'heading' => __( 'CSS', 'eventsbyrsquare-core' ),
                        'param_name' => 'css',
                        'group' => __( 'Design options', 'eventsbyrsquare-core' ),
                    ]
                ],
                'js_view' => 'VcColumnView'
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

            if ( empty($image) ) {
                return;
            }

            $dynamicId = "rpay-imagebox-container-{$this->helper->uniqueId()}";

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $additionalCss = [
                'imagebox-content--' . $content_position
            ];

            $additionalCss = trim(implode(' ', $additionalCss));

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $styleProps = $this->styleProp([
                '--imagebox-bg-color'   => $background,
                '--imagebox-gap'        => $gap . 'px',
                '--imagebox-ca_size'    => $content_area_size . 'px',
                '--imagebox-border-rad' => $border_radius . 'px',
            ]);

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="rpay-imagebox-container<?php echo !empty($additionalCss) ? ' '.$additionalCss: '' ?><?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo $styleProps; ?>">
                <div class="rpay-imagebox__inner">
                    <?php if( $image_position === 'left' ) : ?>
                        <?php echo $this->loadImageForBox($params); ?>
                    <?php endif; ?>
                    <div class="rpay-imagebox__content">
                        <?php echo do_shortcode($content); ?>
                    </div>
                    <?php if( $image_position === 'right' ) : ?>
                        <?php echo $this->loadImageForBox($params); ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Load the image for the box.
         *
         * @param array $params
         * @return string
         */
        private function loadImageForBox(array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $image = wp_get_attachment_image_src($image, 'full')[0];
            $image2x = wp_get_attachment_image_src($image_2x, 'full')[0];
            $srcsetMultiplier = '2x';

            if ( empty($image_2x) ) {
                $image2x = $image;
                $srcsetMultiplier = '1x';
            }

            ob_start();
            ?>
            <div class="rpay-imagebox__imagewrap">
                <img src="<?php echo $image; ?>" alt="image-box" class="rpay-imagebox__image" srcset="<?php echo $image2x; ?> <?php echo $srcsetMultiplier; ?>">
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new RPayImageBoxContainer();
}
