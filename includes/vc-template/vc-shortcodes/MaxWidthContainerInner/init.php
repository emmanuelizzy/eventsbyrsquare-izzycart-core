<?php

if( ! class_exists('MaxWidthContainerInner') ) {

    class MaxWidthContainerInner extends ICoreWPBakeryShortCodesContainer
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
            return 'rpay_width_container_inner';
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

            $this->vcMapper( array(
                'name'          => __( 'Max Width Container Inner', 'igxhealth-core' ),
                'description'   => 'Maximum width to content in max width container',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName},edenbrooks_width_container"
                ),
                "show_settings_on_create" => false,
                'params'        => array(
                    array(
                        "type"          => "textfield",
                        "class"         => "",
                        "heading"       => __( "Max. Width", 'igxhealth-core' ),
                        "param_name"    => "max_width",
                        'admin_label'   => true,
                        'value'         => '100%',
                        'group'         => __('General', 'igxhealth-core'),
                        "description"   => __( "Enter the maximum width for this container. {$this->futherQuestion}", 'igxhealth-core' ),
                    ),
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Alignment', 'igxhealth-core' ),
                        'param_name' => 'alignment',
                        'admin_label' => true,
                        'group' => __('General', 'igxhealth-core'),
                        "value" => array (
                           __('- Select -', 'igxhealth-core')    => '',
                           __( 'Center', 'igxhealth-core' )      => 'center',
                           __( 'Left', 'igxhealth-core' )        => 'left',
                           __( 'Right', 'igxhealth-core' )       => 'right',
                        ),
                        'std' => 'center',
                        'description' => __( "Select alignment of content in container. {$this->futherQuestion}", 'igxhealth-core' )
                    ),


                    array(
                        'type' => 'textfield',
                        'class' => '',
                        'heading' => __( 'Section ID', 'igxhealth-core' ),
                        'param_name' => 'section_id',
                        'admin_label' => false,
                        'group' => __('Styling', 'igxhealth-core'),
                        "value" => '',
                        "description" => sprintf(__( 'Enter row ID (Note: make sure it is unique and valid according to %1sw3c specification%2s).', 'igxhealth-core' ), '<a href="http://www.w3schools.com/tags/att_global_id.asp" target="_blank">', '</a>' )
                     ),
                    array(
                        "type" => "textfield",
                        "heading" => __("Extra class name", 'igxhealth-core'),
                        "param_name" => "extracss",
                        'group' => __('Styling', 'igxhealth-core'),
                        "description" => __("If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.", 'igxhealth-core')
                    ),

                    array(
                        'type' => 'css_editor',
                        'heading' => __( 'CSS', 'igxhealth-core' ),
                        'param_name' => 'css',
                        'group' => __( 'Design options', 'igxhealth-core' ),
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

            $dynamic_id = "rpay-width-child-container-{$this->helper->uniqueId()}";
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
            <div id="<?php echo $dynamic_id; ?>" class="rpay-width-child-container <?php echo $alignmentClass; ?><?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>">
                <?php echo do_shortcode($content); ?>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new MaxWidthContainerInner();
}
