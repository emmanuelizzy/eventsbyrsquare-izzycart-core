<?php

if( ! class_exists('ColoredRotatingPill') ) {

    class ColoredRotatingPill extends ICoreWPBakeryShortcode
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
                'border_radius'             => 30,
                'pill_padding'              => '8px|16px|8px|18px',
                'title_size'                => '16px|100%|500',
                'rotation'                  => '5.98deg',

                'background_color'          => '#F86E47',
                'border_color'              => '#F86E47',
                'text_color'                => '#FFFFFF',

                'section_id'                => '',
                'extracss'                  => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            //
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'colored-rotating-pill';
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
                'name'                      => __( 'Colored Rotating Pill', 'eventsbyrsquare-core' ),
                'description'               => 'Add colored rotating pill to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addSpacingParam(__('Pill padding', 'eventsbyrsquare-core'), 'pill_padding', '8px|16px|8px|18px');

                    $this->addFontSizer(__('Font Size', 'eventsbyrsquare-core'), 'title_size', '16px|100%|500', [
                        'description' => __('Select the font size, line height and font weight for this title', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Rotation', 'eventsbyrsquare-core'), 'rotation', '5.98deg', [
                        'description' => __('Enter the rotation value in degrees. between 0 and 360deg', 'eventsbyrsquare-core'),
                    ]);


                    $this->addSeparator(__('Border Settings', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Border width', 'eventsbyrsquare-core'), 'border_width', 0, 0, 20, 'px');

                    $this->addDropdownParam(__('Button style', 'eventsbyrsquare-core'), 'border_style', [
                        __('Solid', 'eventsbyrsquare-core')   => 'solid',
                        __('Double', 'eventsbyrsquare-core') => 'double',
                        __('Dashed', 'eventsbyrsquare-core')  => 'dashed',
                        __('Dotted', 'eventsbyrsquare-core')  => 'dotted',
                    ], 'solid');

                    $this->addNumberParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', 30, 0, 200, 'px');


                    // Color Group Settings
                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', '#F86E47', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color', 'eventsbyrsquare-core'), 'border_color', '#F86E47', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'text_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);


                    // Styling Group Settings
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

            $dynamicId = "colored-rotating-pill-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="colored-rotating-pill-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?>">
                <div class="colored-rotating-pill__inner">
                    <span class="colored-rotating-pill__text"><?php echo $title; ?></span>
                </div>
                <span iCoreHidden>
                    <style type="text/css" id="<?php echo $dynamicId; ?>-css"><?php echo $this->compileStyling($dynamicId, $params) ?></style>
                </span>
            </div>
            <?php
            return ob_get_clean();
        }

        private function compileStyling(string $dynamicId, array $params)
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $paddingObj = $this->helper->resolveSpacing($pill_padding);
            $sizerObj = $this->helper->resolveFontSizer($title_size);

            $css = "
                #{$dynamicId}.colored-rotating-pill-container {
                    border-radius: {$border_radius}px;
                    display: -webkit-inline-box;
                    display: -ms-inline-flexbox;
                    display: inline-flex;
                    -webkit-box-align: center;
                        -ms-flex-align: center;
                            align-items: center;
                    -webkit-box-pack: center;
                        -ms-flex-pack: center;
                            justify-content: center;
                    background-color: {$background_color};
                    border: {$border_width}px {$border_style} {$border_color};
                    -webkit-transform: rotate({$rotation});
                    -ms-transform: rotate({$rotation});
                        transform: rotate({$rotation});
                }
                #{$dynamicId} > .colored-rotating-pill__inner {
                    padding: {$paddingObj->top} {$paddingObj->right} {$paddingObj->bottom} {$paddingObj->left};
                    font-size: {$sizerObj->font_size};
                    line-height: {$sizerObj->line_height};
                    font-weight: {$sizerObj->font_weight};
                    color: {$text_color};
                }
            ";

            return ICoreSanitizer::sanitizeCSS($css);
        }
    }

    new ColoredRotatingPill();
}
