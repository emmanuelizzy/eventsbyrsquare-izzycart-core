<?php

if( ! class_exists('ICoreButton') ) {

    class ICoreButton extends ICoreWPBakeryShortcode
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

                'background_color'          => '#222222',
                'border_color'              => '#222222',
                'text_color'                => '#FFFFFF',
                'background_hover_color'    => '#000000',
                'border_hover_color'        => '#000000',
                'text_hover_color'          => '#FFFFFF',

                'add_icon'                  => '',
                'icon'                      => 'remixicons-arrow-right-double-line',
                'icon_position'             => 'right',
                'icon_gap'                  => 15,

                'section_id'                => '',
                'extracss'                  => '',
                'btn_padding'               => '24px|34px|24px|34px',

                'css'                       => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_button',
                $this->vcAssetUrl('icore-button.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-button';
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
                'name'                      => __( 'iCore Button', 'eventsbyrsquare-core' ),
                'description'               => 'Add button element to page',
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
                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', '#222222', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Background color (Hover)', 'eventsbyrsquare-core'), 'background_hover_color', '#000000', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'text_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color (Hover)', 'eventsbyrsquare-core'), 'text_hover_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color', 'eventsbyrsquare-core'), 'border_color', '#222222', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color (Hover)', 'eventsbyrsquare-core'), 'border_hover_color', '#000000', ['group' => __('Color', 'eventsbyrsquare-core')]);


                    // Icon Group Settings
                    $this->addCheckboxParam(__('Add icon', 'eventsbyrsquare-core'), 'add_icon', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', ['group' => __('Icon', 'eventsbyrsquare-core')]);

                    $this->addIconManagerParam(__('Icon', 'eventsbyrsquare-core'), 'icon', 'remixicons-arrow-right-double-line', [
                        'group'         => __('Icon', 'eventsbyrsquare-core'),
                        'description'   => __('Select icon from library.', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'add_icon',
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
                            'element'   => 'add_icon',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addNumberParam(__('Icon gap', 'eventsbyrsquare-core'), 'icon_gap', 15, 0, 100, 'px', [
                        'group'         => __('Icon', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'add_icon',
                            'value'     => ['_yes'],
                        ]
                    ]);


                    // Styling Group Settings
                    $this->addSpacingParam(__('Button padding', 'eventsbyrsquare-core'), 'btn_padding', '24px|34px|24px|34px', [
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

            $dynamicId = "icore-button-el-{$this->helper->uniqueId()}";

            $preparedCss = [];
            $linkAdditionalCss = [];

            $preparedCss[] = 'icore-button-align--' . $alignment;

            if ( !empty($smooth_scroll) && str_starts_with($link, '#')  ) {
                $linkAdditionalCss[] = 'anchor-link';
            }

            if ( $this->helper->isOptionChecked($full_width) ) {
                $preparedCss[] = 'icore-button-size--fillwidth';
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
                '--icore-button-border-r'            => $border_radius . 'px',
                '--icore-button-icon-gap'            => $icon_gap . 'px',
                '--icore-button-bg-color'            => $background_color,
                '--icore-button-text-color'          => $text_color,
                '--icore-button-bg-hvr-color'        => $background_hover_color,
                '--icore-button-text-hvr-color'      => $text_hover_color,
                '--icore-button-bordr-width'         => $border_width . 'px',
                '--icore-button-bordr-style'         => $border_style,
                '--icore-button-border-color'        => $border_color,
                '--icore-button-border-hvr-color'    => $border_hover_color,
                '--icore-button-text-size'           => $text_size . 'px',
                '--icore-button-text-line-height'    => $text_line_height . 'px',
                '--icore-button-text-font-wgt'       => $font_weight,
                '--icore-button-pt'                  => $paddingObj->top,
                '--icore-button-pr'                  => $paddingObj->right,
                '--icore-button-pb'                  => $paddingObj->bottom,
                '--icore-button-pl'                  => $paddingObj->left,
            ]);

            $_link = '#';
            $linkTarget = '_self';

            if (!empty($link)) {
                $logoLink = vc_build_link($link);
                $_link = $logoLink['url'];
                $linkTarget = $logoLink['target'];
            }

            $advancedClickActionEnabled = $this->helper->toBoolean($advance_click_action);
            $addIconToButton = $this->helper->toBoolean($add_icon);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-button-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo $styleProps; ?>">
                <a
                    class="icore-button__btn<?php echo (!empty($linkAdditionalCss)) ? ' '.$linkAdditionalCss: ''; ?>"
                    href="<?php echo $_link ?>"
                    target="<?php echo $linkTarget ?>"
                    <?php echo $advancedClickActionEnabled ? 'onclick="'. $onclick_action .'"' : ''; ?>
                >
                    <?php if( $addIconToButton && strtolower($icon_position) === 'left' ) : ?>
                        <?php echo $this->loadButtonIcon($icon); ?>
                    <?php endif; ?>

                    <span class="icore-button__btn__text"><?php echo $title; ?></span>

                    <?php if( $addIconToButton && strtolower($icon_position) === 'right' ) : ?>
                        <?php echo $this->loadButtonIcon($icon); ?>
                    <?php endif; ?>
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
        private function loadButtonIcon(string $icon): string
        {
            ob_start();
            ?>
            <span class="icore-button__btn__icon">
                <i class="<?php echo $icon ?>"></i>
            </span>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreButton();
}
