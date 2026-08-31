<?php

if( ! class_exists('FlexContainer') ) {

    class FlexContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'flex_direction'    => 'row',
                'align_items'       => 'flex-start',
                'justify_content'   => 'flex-start',
                'gap'               => 0,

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
                $this->prefix . '_flex_box',
                $this->vcAssetUrl('flex-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_flex_box';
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
                'name'                      => __( 'Flex Box', 'eventsbyrsquare-core' ),
                'description'               => 'Add flex container element to page',
                'as_parent'                 => [
                    'except' => "{$this->shortcodeName}"
                ],
                'js_view'                   => 'VcColumnView',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addDropdownParam(__('Flex direction', 'eventsbyrsquare-core'), 'flex_direction', [
                        __('- Select -', 'eventsbyrsquare-core')         => '',
                        __( 'Row', 'eventsbyrsquare-core' )              => 'row',
                        __( 'Column', 'eventsbyrsquare-core' )           => 'column',
                        __( 'Row Reversed', 'eventsbyrsquare-core' )     => 'row-reversed',
                        __( 'Column Reversed', 'eventsbyrsquare-core' )  => 'column-reversed',
                    ], 'row', [
                        'admin_label' => true,
                        'description' => __( 'Select the align item type for the flex container', 'eventsbyrsquare-core' )
                    ]);

                    $this->addDropdownParam(__('Align items', 'eventsbyrsquare-core'), 'align_items', [
                        __('- Select -', 'eventsbyrsquare-core')     => '',
                        __( 'Flex Start', 'eventsbyrsquare-core' )   => 'flex-start',
                        __( 'Center', 'eventsbyrsquare-core' )       => 'center',
                        __( 'Flex End', 'eventsbyrsquare-core' )     => 'flex-end',
                    ], 'flex-start', [
                        'admin_label' => true,
                        'description' => __( 'Select the align item type for the flex container', 'eventsbyrsquare-core' )
                    ]);

                    $this->addDropdownParam(__('Justify content', 'eventsbyrsquare-core'), 'justify_content', [
                        __('- Select -', 'eventsbyrsquare-core')     => '',
                        __( 'Flex Start', 'eventsbyrsquare-core' )   => 'flex-start',
                        __( 'Center', 'eventsbyrsquare-core' )       => 'center',
                        __( 'Flex End', 'eventsbyrsquare-core' )     => 'flex-end',
                    ], 'flex-start', [
                        'admin_label' => true,
                        'description' => __( 'Select the justify item type for the flex container', 'eventsbyrsquare-core' )
                    ]);

                    $this->addNumberParam(__('Gap', 'eventsbyrsquare-core'), 'gap', 0, 0, 500, 'px', ['admin_label' => true]);

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();

                    // Design Options Group Settings
                    $this->addDesignOptionParam();
                }),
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

            $dynamicId = "flex-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'flex-box-dir-' . $flex_direction;
            $preparedCss[] = 'flex-box-item-' . $align_items;
            $preparedCss[] = 'flex-box-justify-' . $justify_content;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(' ', $preparedCss);
            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $styleProps = $this->styleProp([
                '--flex-box-gap' => $gap. 'px',
            ]);

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="flex-box-wrapper<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <?php echo do_shortcode($content); ?>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new FlexContainer();
}