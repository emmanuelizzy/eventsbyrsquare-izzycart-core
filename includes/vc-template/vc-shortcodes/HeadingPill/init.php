<?php

if( ! class_exists('HeadingPill') ) {

    class HeadingPill extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'                     => '',
                'border_width'              => 0,
                'border_style'              => 'solid',
                'border_radius'             => 8,
                'pill_padding'              => '4px|8px|4px|8px',
                'alignment'                 => 'left',
                'title_size'                => '16px|24px|600',

                'background_color'          => 'rgba(124, 207, 36, 0.2)',
                'border_color'              => 'rgba(124, 207, 36, 0.2)',
                'text_color'                => '#5CA70D',

                'section_id'                => '',
                'extracss'                  => '',

                'css'                       => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_heading_pill',
                $this->vcAssetUrl('heading-pill.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'heading-pill';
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
                'name'                      => __( 'Heading Pill', 'eventsbyrsquare-core' ),
                'description'               => 'Add heading pill element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addAlignmentParam(__('Alignment', 'eventsbyrsquare-core'), 'alignment', 'left');

                    $this->addSpacingParam(__('Pill padding', 'eventsbyrsquare-core'), 'pill_padding', '4px|8px|4px|8px');

                    $this->addFontSizer(__('Font Size', 'eventsbyrsquare-core'), 'title_size', '16px|24px|600', [
                        'description' => __('Select the font size, line height and font weight for this title', 'eventsbyrsquare-core'),
                    ]);


                    $this->addSeparator(__('Border Settings', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Border width', 'eventsbyrsquare-core'), 'border_width', 0, 0, 20, 'px');

                    $this->addDropdownParam(__('Button style', 'eventsbyrsquare-core'), 'border_style', [
                        __('Solid', 'eventsbyrsquare-core')   => 'solid',
                        __('Double', 'eventsbyrsquare-core') => 'double',
                        __('Dashed', 'eventsbyrsquare-core')  => 'dashed',
                        __('Dotted', 'eventsbyrsquare-core')  => 'dotted',
                    ], 'solid');

                    $this->addNumberParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', 8, 0, 200, 'px');


                    // Color Group Settings
                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', 'rgba(124, 207, 36, 0.2)', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color', 'eventsbyrsquare-core'), 'border_color', 'rgba(124, 207, 36, 0.2)', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'text_color', '#5CA70D', ['group' => __('Color', 'eventsbyrsquare-core')]);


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

            $dynamicId = "heading-pill-el-{$this->helper->uniqueId()}";

            $preparedCss = [];
            $linkAdditionalCss = [];

            $preparedCss[] = 'heading-pill-align--' . $alignment;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);
            $paddingObj = $this->helper->resolveSpacing($pill_padding);
            $sizerObj = $this->helper->resolveFontSizer($title_size);

            $styleProps = $this->styleProp([
                '--heading-pill-border-r'            => $border_radius . 'px',
                '--heading-pill-bg-color'            => $background_color,
                '--heading-pill-border-color'        => $border_color,
                '--heading-pill-text-color'          => $text_color,
                '--heading-pill-bordr-width'         => $border_width . 'px',
                '--heading-pill-bordr-style'         => $border_style,
                '--heading-pill-pt'                  => $paddingObj->top,
                '--heading-pill-pr'                  => $paddingObj->right,
                '--heading-pill-pb'                  => $paddingObj->bottom,
                '--heading-pill-pl'                  => $paddingObj->left,
                '--heading-pill-fz'                  => $sizerObj->font_size,
                '--heading-pill-lh'                  => $sizerObj->line_height,
                '--heading-pill-fw'                  => $sizerObj->font_weight,
            ]);

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="heading-pill-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="heading-pill__inner">
                    <span class="heading-pill__text"><?php echo $title; ?></span>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new HeadingPill();
}
