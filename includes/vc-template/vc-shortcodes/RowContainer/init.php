<?php

if( ! class_exists('RPayRowContainer') ) {

    class RPayRowContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'col_large'       => 'smunk_col_lg_12',
                'col_medium'      => 'smunk_col_md_12',
                'col_small'       => 'smunk_col_sm_12',
                'col_mobile'      => 'smunk_col_12',
                'equal_height'    => '_yes',
                'wrap_col'        => '',
                'section_id'      => '',
                'extracss'        => '',
                'css'             => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'rpay_row_container';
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
                'name'          => __( 'RPay Row Container', 'eventsbyrsquare-core' ),
                'description'   => 'Wrap Elements in hillstar-row container',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName}"
                ), // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'        => array(
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Column (Large Screen)', 'eventsbyrsquare-core' ),
                        'param_name' => 'col_large',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array (
                           __('- Select -', 'eventsbyrsquare-core')     => '',
                           __( '1 Column', 'eventsbyrsquare-core' )     => 'smunk_col_lg_12',
                           __( '2 Column', 'eventsbyrsquare-core' )     => 'smunk_col_lg_6',
                           __( '3 Column', 'eventsbyrsquare-core' )     => 'smunk_col_lg_4',
                           __( '4 Column', 'eventsbyrsquare-core' )     => 'smunk_col_lg_3',
                           __( '6 Column', 'eventsbyrsquare-core' )     => 'smunk_col_lg_2',
                        ),
                        'std' => 'smunk_col_lg_12',
                        'description' => __( 'Select column size for large screen (Bootstrap lg screen)', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Column (Medium Screen)', 'eventsbyrsquare-core' ),
                        'param_name' => 'col_medium',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array (
                           __('- Select -', 'eventsbyrsquare-core')     => '',
                           __( '1 Column', 'eventsbyrsquare-core' )     => 'smunk_col_md_12',
                           __( '2 Column', 'eventsbyrsquare-core' )     => 'smunk_col_md_6',
                           __( '3 Column', 'eventsbyrsquare-core' )     => 'smunk_col_md_4',
                           __( '4 Column', 'eventsbyrsquare-core' )     => 'smunk_col_md_3',
                           __( '6 Column', 'eventsbyrsquare-core' )     => 'smunk_col_md_2',
                        ),
                        'std' => 'smunk_col_md_12',
                        'description' => __( 'Select column size for medium screen (Bootstrap md screen)', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Column (Small Screen)', 'eventsbyrsquare-core' ),
                        'param_name' => 'col_small',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array (
                           __('- Select -', 'eventsbyrsquare-core')     => '',
                           __( '1 Column', 'eventsbyrsquare-core' )     => 'smunk_col_sm_12',
                           __( '2 Column', 'eventsbyrsquare-core' )     => 'smunk_col_sm_6',
                           __( '3 Column', 'eventsbyrsquare-core' )     => 'smunk_col_sm_4',
                           __( '4 Column', 'eventsbyrsquare-core' )     => 'smunk_col_sm_3',
                           __( '6 Column', 'eventsbyrsquare-core' )     => 'smunk_col_sm_2',
                        ),
                        'std' => 'smunk_col_sm_12',
                        'description' => __( 'Select column size for large screen (Bootstrap sm screen)', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'dropdown',
                        'class' => '',
                        'heading' => __( 'Column (Mobile Screen)', 'eventsbyrsquare-core' ),
                        'param_name' => 'col_mobile',
                        'admin_label' => true,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array (
                           __('- Select -', 'eventsbyrsquare-core')    => '',
                           __( '1 Column', 'eventsbyrsquare-core' )     => 'smunk_col_12',
                           __( '2 Column', 'eventsbyrsquare-core' )     => 'smunk_col_6',
                           __( '3 Column', 'eventsbyrsquare-core' )     => 'smunk_col_4',
                           __( '4 Column', 'eventsbyrsquare-core' )     => 'smunk_col_3',
                           __( '6 Column', 'eventsbyrsquare-core' )     => 'smunk_col_2',
                        ),
                        'std' => 'smunk_col_12',
                        'description' => __( 'Select column size for mobile screen (Bootstrap modile screen)', 'eventsbyrsquare-core' )
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Equal Height', 'eventsbyrsquare-core' ),
                        'param_name' => 'equal_height',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "_yes",
                        "description" => __( "Check this if you want all the children element to have same height. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
                    ),
                    array(
                        'type' => 'checkbox',
                        'class' => '',
                        'heading' => __( 'Wrap Children with Columns', 'eventsbyrsquare-core' ),
                        'param_name' => 'wrap_col',
                        'admin_label' => false,
                        'group' => __('General', 'eventsbyrsquare-core'),
                        "value" => array(
                           'Yes' => '_yes',
                        ),
                        'std' => "",
                        "description" => __( "Check this to wrap any third-party module with the above set columns. Some module allowed in this Container row are not by Emmanuel and are third-party, so this is required to wrap their code with the column classes. {$this->futherQuestion}", 'eventsbyrsquare-core' ),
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

            $el_column = '';
            $pattern = '/[_]/';
            $columnClasses = array();

            $columnClasses['lg']  = preg_replace($pattern, '-', $col_large);
            $columnClasses['md']  = preg_replace($pattern, '-', $col_medium);
            $columnClasses['sm']  = preg_replace($pattern, '-', $col_small);
            $columnClasses['s']   = preg_replace($pattern, '-', $col_mobile);

            foreach ($columnClasses as $key => $columnClass) {
                $el_column .= $columnClass.' ';
            }

            $dynamic_id = "rpay-row-container-{$this->helper->uniqueId()}";

            if ($section_id) {
                $dynamic_id = $section_id;
            }

            $css_class = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>

            <div id="<?php echo $dynamic_id; ?>" class="rpay_row_container smunk-row<?php echo (!empty($extracss)) ? ' '.$extracss : ''; ?><?php echo (!empty($css_class)) ? ' '.esc_attr( $css_class ) : ''; ?>">
                <?php echo do_shortcode($content); ?>
            </div>

            <div>
                <script type="text/javascript">
                    jQuery(document).ready(function($) {
                        <?php if ( $wrap_col == '_yes' || !empty($wrap_col) ): ?>
                            $('#<?php echo $dynamic_id; ?> > *').wrap('<div class="<?php echo trim($el_column); ?>"></div>');
                        <?php endif; ?>
                        <?php if ( $equal_height == '_yes' || !empty($equal_height) ): ?>
                            <?php if ( $wrap_col == '_yes' || !empty($wrap_col) ): ?>
                                $('#<?php echo $dynamic_id; ?> > div[class*=smunk-col-] > *').css({
                                    height: "100%",
                                    marginBottom: "30px"
                                });
                            <?php else : ?>
                                $('#<?php echo $dynamic_id; ?> > *').css({
                                    height: "100%",
                                    marginBottom: "30px"
                                });
                            <?php endif; ?>
                        <?php endif; ?>
                    });
                </script>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new RPayRowContainer();
}
