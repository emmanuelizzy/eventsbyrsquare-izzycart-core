<?php

if( ! class_exists('FancyButton') ) {

    class FancyButton extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'                     => '',
                'link'                      => '',
                'border_radius'             => 0,
                'full_width'                => '',
                'alignment'                 => 'left',
                'smooth_scroll'             => '',
                'advance_click_action'      => '',
                'onclick_action'            => '',
                'border_width'              => 0,
                'border_style'              => 'solid',
                'text_size'                 => 14,
                'text_line_height'          => 16,
                'font_weight'               => 700,

                'scheme_color'              => '#222222',
                'background_color'          => '#FFFFFF',
                'border_color'              => '#222222',
                'text_color'                => '#FFFFFF',
                'icon_color'                => '#FFFFFF',
                'background_hover_color'    => '#FFFFFF',
                'border_hover_color'        => '#000000',
                'text_hover_color'          => '#FFFFFF',
                'icon_hover_color'          => '#FFFFFF',
                'psuedo_color'              => '#FFFFFF',

                'use_custom_svg_icon'       => '',
                'icon'                      => 'remixicons-arrow-right-line',
                'icon_position'             => 'right',
                'icon_gap'                  => 5,

                'section_id'                => '',
                'extracss'                  => '',
                'btn_padding'               => '6px|6px|6px|6px',

                'css'                       => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_fancy_button',
                $this->vcAssetUrl('fancy-button.min.css'),
                [],
                '1.0.1'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-fancy-button';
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
                'name'                      => __( 'Fancy Button', 'eventsbyrsquare-core' ),
                'description'               => 'Add fancy button element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addLinkParam(__('URL (Link)', 'eventsbyrsquare-core'), 'link', '', ['admin_label' => true]);

                    $this->addNumberParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', 0, 0, 200, 'px');

                    $this->addCheckboxParam(__('Set full width button?', 'eventsbyrsquare-core'), 'full_width', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '');

                    $this->addAlignmentParam(__('Button alignment', 'eventsbyrsquare-core'), 'alignment', 'left');

                    $this->addCheckboxParam(__('Advanced on click action', 'eventsbyrsquare-core'), 'advance_click_action', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', ['description' => __('Insert inline onclick javascript action.', 'eventsbyrsquare-core')]);

                    $this->addTextParam(__('On click code', 'eventsbyrsquare-core'), 'onclick_action', '', [
                        'description'   => __('Enter onclick action code.', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'advance_click_action',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addCheckboxParam(__('Smooth scroll?', 'eventsbyrsquare-core'), 'smooth_scroll', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', ['description' => __('for #anchor navigation', 'eventsbyrsquare-core')]);


                    $this->addSeparator(__('Button Font and Border Style', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Border width', 'eventsbyrsquare-core'), 'border_width', 0, 0, 20, 'px');

                    $this->addDropdownParam(__('Button style', 'eventsbyrsquare-core'), 'border_style', [
                        __('Solid', 'eventsbyrsquare-core')   => 'solid',
                        __('Double', 'eventsbyrsquare-core') => 'double',
                        __('Dashed', 'eventsbyrsquare-core')  => 'dashed',
                        __('Dotted', 'eventsbyrsquare-core')  => 'dotted',
                    ], 'solid');

                    $this->addNumberParam(__('Text size', 'eventsbyrsquare-core'), 'text_size', 14, 1, 50, 'px');

                    $this->addNumberParam(__('Text line height', 'eventsbyrsquare-core'), 'text_line_height', 16, 1, 100, 'px');

                    $this->addFontWeightParam(__('Font weight', 'eventsbyrsquare-core'), 'font_weight', 700);


                    // Color Group Settings
                    $this->addColorParam(__('Button color scheme', 'eventsbyrsquare-core'), 'scheme_color', '#222222', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Background color (Hover)', 'eventsbyrsquare-core'), 'background_hover_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'text_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color (Hover)', 'eventsbyrsquare-core'), 'text_hover_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Icon color', 'eventsbyrsquare-core'), 'icon_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Icon color (Hover)', 'eventsbyrsquare-core'), 'icon_hover_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color', 'eventsbyrsquare-core'), 'border_color', '#222222', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color (Hover)', 'eventsbyrsquare-core'), 'border_hover_color', '#000000', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Psuedo Color', 'eventsbyrsquare-core'), 'psuedo_color', '#FFFFFF', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                        'description' => __('This color will be applied to the button when the button is hovered, active or visited.', 'eventsbyrsquare-core'),
                    ]);


                    // Icon Group Settings
                    $this->addCheckboxParam(__('Use custom icon', 'eventsbyrsquare-core'), 'use_custom_svg_icon', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', [
                        'group' => __('Icon', 'eventsbyrsquare-core'),
                        'description' => __('If this is selected, you will override the default SVG icon and use icon from the icon selection below.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addIconManagerParam(__('Icon', 'eventsbyrsquare-core'), 'icon', 'remixicons-arrow-right-double-line', [
                        'group'         => __('Icon', 'eventsbyrsquare-core'),
                        'description'   => __('Select icon from library.', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'use_custom_svg_icon',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addDropdownParam(__('Icon position', 'eventsbyrsquare-core'), 'icon_position', [
                        __('Left', 'eventsbyrsquare-core')   => 'left',
                        __('Right', 'eventsbyrsquare-core')  => 'right',
                    ], 'right', [
                        'group'         => __('Icon', 'eventsbyrsquare-core'),
                        'description'   => __('Select icon alignment.', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'use_custom_svg_icon',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addNumberParam(__('Icon gap', 'eventsbyrsquare-core'), 'icon_gap', 5, 0, 100, 'px', [
                        'group'         => __('Icon', 'eventsbyrsquare-core'),
                    ]);


                    // Styling Group Settings
                    $this->addSpacingParam(__('Button padding', 'eventsbyrsquare-core'), 'btn_padding', '6px|6px|6px|6px', [
                        'group' => __('Styling', 'eventsbyrsquare-core'),
                    ]);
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

            $dynamicId = "icore-fancy-button-el-{$this->helper->uniqueId()}";

            $preparedCss = [];
            $linkAdditionalCss = [];

            $preparedCss[] = 'icore-fancy-button-align--' . $alignment;

            if ( !empty($smooth_scroll) && str_starts_with($link, '#')  ) {
                $linkAdditionalCss[] = 'anchor-link';
            }

            if ( $this->helper->isOptionChecked($full_width) ) {
                $preparedCss[] = 'icore-fancy-button-size--fillwidth';
            }

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);
            $linkAdditionalCss = implode(" ", $linkAdditionalCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $paddingObj = $this->helper->resolveSpacing($btn_padding);
            $styleProps = $this->styleProp([
                '--icore-fancy-button-border-r'            => $border_radius . 'px',
                '--icore-fancy-button-icon-gap'            => $icon_gap . 'px',
                '--icore-fancy-button-color-scheme'        => $scheme_color,
                '--icore-fancy-button-bg-color'            => $background_color,
                '--icore-fancy-button-text-color'          => $text_color,
                '--icore-fancy-button-icon-color'          => $icon_color,
                '--icore-fancy-button-bg-hvr-color'        => $background_hover_color,
                '--icore-fancy-button-text-hvr-color'      => $text_hover_color,
                '--icore-fancy-button-icon-hvr-color'      => $icon_hover_color,
                '--icore-fancy-button-bordr-width'         => $border_width . 'px',
                '--icore-fancy-button-bordr-style'         => $border_style,
                '--icore-fancy-button-border-color'        => $border_color,
                '--icore-fancy-button-border-hvr-color'    => $border_hover_color,
                '--icore-fancy-button-psuedo-color'         => $psuedo_color,
                '--icore-fancy-button-text-size'           => $text_size . 'px',
                '--icore-fancy-button-text-line-height'    => $text_line_height . 'px',
                '--icore-fancy-button-text-font-wgt'       => $font_weight,
                '--icore-fancy-button-pt'                  => $paddingObj->top,
                '--icore-fancy-button-pr'                  => $paddingObj->right,
                '--icore-fancy-button-pb'                  => $paddingObj->bottom,
                '--icore-fancy-button-pl'                  => $paddingObj->left,
            ]);

            $_link = '#';
            $linkTarget = '_self';

            if (!empty($link)) {
                $logoLink = vc_build_link($link);
                $_link = $logoLink['url'];
                $linkTarget = $logoLink['target'];
            }

            $advancedClickActionEnabled = $this->helper->toBoolean($advance_click_action);
            $useSvgIcon = $this->helper->toBoolean($use_custom_svg_icon);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-fancy-button-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo $styleProps; ?>">
                <a href="<?php echo $_link ?>" class="icore-fancy-button-link icore-fancy-button-el" role="button" target="<?php echo $linkTarget ?>">
                    <span class="icore-fancy-button__content-wrapper">
                        <span class="icore-fancy-button__icon">
                            <?php if( !$useSvgIcon ) : ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path class="btn-icon__icon" d="M15.52 4.953c-.47.155-.904.523-1.125.956-.109.213-.128.327-.128.758 0 .43.019.546.131.773.101.206.87 1.009 3.384 3.533l3.253 3.266-7.438.014-7.437.014-.267.141a2.097 2.097 0 0 0-.831.834c-.109.213-.129.328-.129.758 0 .431.02.544.129.759.165.323.523.68.845.845l.253.129 7.437.014 7.438.014-3.253 3.266c-2.514 2.524-3.283 3.327-3.384 3.533-.112.227-.131.343-.131.773 0 .594.104.858.489 1.244.386.386.65.49 1.244.49.429 0 .547-.02.773-.131.391-.191 9.972-9.772 10.163-10.163.111-.226.131-.344.131-.773 0-.429-.02-.547-.131-.773-.103-.211-1.155-1.293-4.986-5.129-5.414-5.42-5.101-5.143-5.87-5.172-.235-.009-.487.003-.56.027"></path><path class="btn-icon__icon" d="M15.52 4.953c-.47.155-.904.523-1.125.956-.109.213-.128.327-.128.758 0 .43.019.546.131.773.101.206.87 1.009 3.384 3.533l3.253 3.266-7.438.014-7.437.014-.267.141a2.097 2.097 0 0 0-.831.834c-.109.213-.129.328-.129.758 0 .431.02.544.129.759.165.323.523.68.845.845l.253.129 7.437.014 7.438.014-3.253 3.266c-2.514 2.524-3.283 3.327-3.384 3.533-.112.227-.131.343-.131.773 0 .594.104.858.489 1.244.386.386.65.49 1.244.49.429 0 .547-.02.773-.131.391-.191 9.972-9.772 10.163-10.163.111-.226.131-.344.131-.773 0-.429-.02-.547-.131-.773-.103-.211-1.155-1.293-4.986-5.129-5.414-5.42-5.101-5.143-5.87-5.172-.235-.009-.487.003-.56.027"></path></svg>
                            <?php else : ?>
                                <span class="icore-fancy-button__icon-el">
                                    <?php echo $this->loadButtonIcon($icon, ['item-1']) ?>
                                    <?php echo $this->loadButtonIcon($icon, ['item-2']) ?>
                                </span>
                            <?php endif; ?>
                        </span>
                        <div class="icore-fancy-button__text" data-name="<?php echo $title ?>">
                            <span><?php echo $title ?></span>
                        </div>
                    </span>
                </a>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Load the icon for the button.
         *
         * @param string $icon
         * @return string
         */
        private function loadButtonIcon(string $icon, array $classes = []): string
        {
            $extracss = implode(' ', $classes);
            ob_start();
            ?>
            <span class="icore-fancy-button__icon-el-item<?php echo (is_array($classes) && count($classes)) ? ' '.$extracss : ''; ?>"><i class="<?php echo $icon ?>"></i></span>
            <?php
            return ob_get_clean();
        }
    }

    new FancyButton();
}
