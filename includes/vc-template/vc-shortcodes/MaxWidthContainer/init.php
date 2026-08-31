<?php

if( ! class_exists('MaxWidthContainer') ) {

    class MaxWidthContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'max_width'     => '100%',
                'alignment'     => 'center',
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
            return 'rpay_width_container';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            if ( !defined( 'WPB_VC_VERSION' ) ) {
                return;
            }

            $this->vcMapper( array(
                'name'          => __( 'Max Width Container', 'eventsbyrsquare-core' ),
                'description'   => 'Add maximum width to content',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName}"
                ), // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'        => array(
                    array(
                        "type"          => "textfield",
                        "class"         => "",
                        "heading"       => __( "Max. Width", 'eventsbyrsquare-core' ),
                        "param_name"    => "max_width",
                        'admin_label'   => true,
                        'value'         => '100%',
                        'group'         => __('General', 'eventsbyrsquare-core'),
                        "description"   => __( "Enter the maximum width for this container. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Alignment', 'eventsbyrsquare-core' ),
                        'param_name' => 'alignment',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array (
                           __('- Select -', 'eventsbyrsquare-core')    => '',
                           __( 'Center', 'eventsbyrsquare-core' )      => 'center',
                           __( 'Left', 'eventsbyrsquare-core' )        => 'left',
                           __( 'Right', 'eventsbyrsquare-core' )       => 'right',
                        ),
                        'std' => 'center',
                        'description' => __( "Select alignment of content in container. {$this->futherQuestion}", 'eventsbyrsquare-core' )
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
                "js_view" => 'VcColumnView'
            ) );
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null)
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $dynamic_id = "rpay-width-container-{$this->helper->uniqueId()}";
            if ($section_id) {
                $dynamic_id = $section_id;
            }

            $alignmentClass = "remedialpay-flush-content--{$alignment}";

            $css_class = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>
            <style id="style-<?php echo $dynamic_id; ?>">
                #<?php echo $dynamic_id ?> {
                    position: relative;
                    width: 100%;
                    max-width: <?php echo $max_width ?>;
                }
                #<?php echo $dynamic_id ?>.remedialpay-flush-content--center {
                    margin: 0 auto;
                }
                #<?php echo $dynamic_id ?>.remedialpay-flush-content--left {
                    margin-right: auto;
                }
                #<?php echo $dynamic_id ?>.remedialpay-flush-content--right {
                    margin-left: auto;
                }
                @media screen and (max-width: 767px) {
                    #<?php echo $dynamic_id ?> {
                        max-width: 100%;
                    }
                }
            </style>
            <div id="<?php echo $dynamic_id; ?>" class="rpay-width-container <?php echo $alignmentClass; ?><?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>">
                <?php echo do_shortcode($content); ?>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new MaxWidthContainer();
}
