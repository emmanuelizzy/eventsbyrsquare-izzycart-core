<?php

if( ! class_exists('ICoreListIcon') ) {

    class ICoreListIcon extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'icon'          => 'remixicons-circle-fill',
                'icon_size'     => 8,
                'icon_gap'      => 8,
                'title'         => '',
                'animate_icon'  => '',

                'border_width'      => 0,
                'border_style'      => 'solid',
                'border_radius'     => 10,
                'title_size'        => 18,
                'title_line_height' => 22,
                'font_weight'       => 500,

                'icon_color'    => '#024ba4',
                'border_color'  => '#b4c6e5',
                'title_color'   => '#000000',

                'c_padding'     => '5px|14px|5px|14px',
                'section_id'    => '',
                'extracss'      => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_list_icon',
                $this->vcAssetUrl('list-icon.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-list-icon';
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
                'name'                      => __( 'List Icon', 'eventsbyrsquare-core' ),
                'description'               => 'Add list icon to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addIconManagerParam(__('Icon', 'eventsbyrsquare-core'), 'icon', 'remixicons-circle-fill', [
                        'description'   => __('Select icon from library.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Icon Size', 'eventsbyrsquare-core'), 'icon_size', 12, 4, 512, 'px');

                    $this->addNumberParam(__('Icon Gap', 'eventsbyrsquare-core'), 'icon_gap', 5, 0, 512, 'px');

                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addCheckboxParam(__('Animate icon?', 'eventsbyrsquare-core'), 'animate_icon', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', ['description' => __('Animate the list item icon', 'eventsbyrsquare-core')]);

                    $this->addSeparator(__('Button Font and Border Style', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Border width', 'eventsbyrsquare-core'), 'border_width', 1, 0, 20, 'px');

                    $this->addDropdownParam(__('Button style', 'eventsbyrsquare-core'), 'border_style', [
                        __('Solid', 'eventsbyrsquare-core')    => 'solid',
                        __('Double', 'eventsbyrsquare-core')   => 'double',
                        __('Dashed', 'eventsbyrsquare-core')   => 'dashed',
                        __('Dotted', 'eventsbyrsquare-core')   => 'dotted',
                    ], 'solid');

                    $this->addNumberParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', 8, 0, 200, 'px');

                    $this->addNumberParam(__('Text size', 'eventsbyrsquare-core'), 'title_size', 14, 1, 50, 'px');

                    $this->addNumberParam(__('Text line height', 'eventsbyrsquare-core'), 'title_line_height', 16, 1, 100, 'px');

                    $this->addFontWeightParam(__('Font weight', 'eventsbyrsquare-core'), 'font_weight', 400);


                    // Color Group Settings
                    $this->addColorParam(__('Icon color', 'eventsbyrsquare-core'), 'icon_color', '#024BA4', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);
                    $this->addColorParam(__('Title color', 'eventsbyrsquare-core'), 'title_color', '#000000', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);
                    $this->addColorParam(__('Border color', 'eventsbyrsquare-core'), 'border_color', '#DAEBFF', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);

                    // Styling Group Settings
                    $this->addSpacingParam(__('List Icon padding', 'eventsbyrsquare-core'), 'c_padding', '5px|14px|5px|14px', [
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                    ]);
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();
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

            $dynamicId = "icore-list-icon-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( $animate_icon ) {
                $preparedCss[] = 'icore-list-icon--animate-icon';
            }

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $paddingObj = $this->helper->resolveSpacing($c_padding);
            $styleProps = $this->styleProp([
                '--icore-listicon-border-r'             => $border_radius . 'px',
                '--icore-listicon-icon-size'            => $icon_size . 'px',
                '--icore-listicon-icon-gap'             => $icon_gap . 'px',
                '--icore-listicon-bordr-width'          => $border_width . 'px',
                '--icore-listicon-bordr-style'          => $border_style,
                '--icore-listicon-icon-color'           => $icon_color,
                '--icore-listicon-text-color'           => $title_color,
                '--icore-listicon-bdr-color'            => $border_color,
                '--icore-listicon-text-size'            => $title_size . 'px',
                '--icore-listicon-text-line-height'     => $title_line_height . 'px',
                '--icore-listicon-text-font-wgt'        => $font_weight,
                '--icore-listicon-pt'                   => $paddingObj->top,
                '--icore-listicon-pr'                   => $paddingObj->right,
                '--icore-listicon-pb'                   => $paddingObj->bottom,
                '--icore-listicon-pl'                   => $paddingObj->left,
            ]);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-list-icon-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                <div class="icore-list-icon__inner">
                    <i class="<?php echo $icon ?> icore-list-icon__icon"></i>
                    <span class="icore-list-icon__text"><?php echo $title; ?></span>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreListIcon();
}
