<?php

if( ! class_exists('GridContainer') ) {

    class GridContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'grid_column'           => 3,
                'grid_column_mobile'    => 1,
                'grid_column_tablet'    => 2,
                'row_gap'               => 10,
                'column_gap'            => 10,
                'justify_content'       => 'start',
                'wrap'                  => '_yes',

                'section_id'            => '',
                'extracss'              => '',

                'css'                   => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_grid_box',
                $this->vcAssetUrl('grid-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_grid_box';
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
                'name'                      => __( 'Grid Box', 'igxhealth-core' ),
                'description'               => 'Add grid container element to page',
                'as_parent'                 => [
                    'except' => "{$this->shortcodeName}"
                ],
                'js_view'                   => 'VcColumnView',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addNumberParam(__('Grid column', 'igxhealth-core'), 'grid_column', 3, 1, 6, '', [
                        'admin_label' => true,
                        'description' => __('Set the number of column you want for this grid on desktop screens.', 'igxhealth-core'),
                    ]);

                    $this->addNumberParam(__('Grid column (Tablet)', 'igxhealth-core'), 'grid_column_tablet', 2, 1, 6, '', [
                        'admin_label' => true,
                        'description' => __('Set the number of column you want for this grid on tablet screens.', 'igxhealth-core'),
                    ]);

                    $this->addNumberParam(__('Grid column (Mobile)', 'igxhealth-core'), 'grid_column_mobile', 1, 1, 6, '', [
                        'admin_label' => true,
                        'description' => __('Set the number of column you want for this grid on tablet screens.', 'igxhealth-core'),
                    ]);

                    $this->addNumberParam(__('Row gap', 'igxhealth-core'), 'row_gap', 10, 0, 2000, 'px', ['admin_label' => true]);

                    $this->addNumberParam(__('Column gap', 'igxhealth-core'), 'column_gap', 10, 0, 2000, 'px', ['admin_label' => true]);

                    $this->addDropdownParam(__('Justify grid items', 'igxhealth-core'), 'justify_content', [
                        __('Start', 'igxhealth-core')         => 'start',
                        __('End', 'igxhealth-core')           => 'end',
                        __('Center', 'igxhealth-core')        => 'center',
                        __('Space Between', 'igxhealth-core') => 'space_between',
                        __('Space Around', 'igxhealth-core')  => 'space_around',
                        __('Space Evenly', 'igxhealth-core')  => 'space_evenly',
                        __('Stretch', 'igxhealth-core')       => 'stretch',
                    ], 'start', []);

                    $this->addCheckboxParam(__('Wrap grid items?', 'igxhealth-core'), 'wrap', [
                        __('Yes', 'igxhealth-core')  => '_yes',
                    ], '_yes');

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

            $dynamicId = "grid-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];
            $preparedCss[] = 'grid-box__justify--' . $justify_content;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            if ( $this->helper->isOptionChecked($wrap) ) {
                $preparedCss[] = 'grid-box--wrap';
            } else {
                $preparedCss[] = 'grid-box--nowrap';
            }

            $preparedCss = implode(" ", $preparedCss);

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $styleProps = $this->styleProp([
                '--grid-box-column'     => $grid_column,
                '--grid-box-column-t'   => $grid_column_tablet,
                '--grid-box-column-m'   => $grid_column_mobile,
                '--grid-box-row-gap'    => $row_gap . 'px',
                '--grid-box-column-gap' => $column_gap . 'px',
            ]);

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="grid-box-wrapper<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <?php echo do_shortcode($content); ?>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new GridContainer();
}