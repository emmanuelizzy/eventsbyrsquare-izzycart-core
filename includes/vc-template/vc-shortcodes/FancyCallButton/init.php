<?php

if( ! class_exists('FancyCallButton') ) {

    class FancyCallButton extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'                     => __('Call or Text', 'eventsbyrsquare-core'),
                'phone_number'              => '12345678990',
                'border_radius'             => 0,
                'full_width'                => '',
                'alignment'                 => 'left',
                'border_width'              => 0,
                'border_style'              => 'solid',
                'text_size'                 => 14,
                'text_line_height'          => 16,
                'font_weight'               => 500,
                'phone_number_size'         => 18,
                'phone_number_line_height'  => 19,
                'phone_number_font_weight'  => 700,

                'scheme_color'              => '#222222',
                'background_color'          => '#FFFFFF',
                'border_color'              => '#222222',
                'text_color'                => '#FFFFFF',
                'icon_color'                => '#FFFFFF',
                'background_hover_color'    => '#FFFFFF',
                'border_hover_color'        => '#000000',
                'text_hover_color'          => '#FFFFFF',
                'icon_hover_color'          => '#FFFFFF',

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
                $this->prefix . '_fancy_call_button',
                $this->vcAssetUrl('fancy-call-button.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-fancy-call-button';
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
                'name'                      => __( 'Fancy Call Button', 'eventsbyrsquare-core' ),
                'description'               => 'Add fancy call button element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Text', 'eventsbyrsquare-core'), 'title', __('Call or Text', 'eventsbyrsquare-core'), ['admin_label' => true]);

                    $this->addTextParam(__('Phone number', 'eventsbyrsquare-core'), 'phone_number', '12345678990', ['admin_label' => true]);

                    $this->addNumberParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', 0, 0, 200, 'px');

                    $this->addCheckboxParam(__('Set full width button?', 'eventsbyrsquare-core'), 'full_width', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '');

                    $this->addAlignmentParam(__('Button alignment', 'eventsbyrsquare-core'), 'alignment', 'left');


                    $this->addSeparator(__('Button Font and Border Style', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Border width', 'eventsbyrsquare-core'), 'border_width', 0, 0, 20, 'px');

                    $this->addDropdownParam(__('Button style', 'eventsbyrsquare-core'), 'border_style', [
                        __('Solid', 'eventsbyrsquare-core')   => 'solid',
                        __('Double', 'eventsbyrsquare-core') => 'double',
                        __('Dashed', 'eventsbyrsquare-core')  => 'dashed',
                        __('Dotted', 'eventsbyrsquare-core')  => 'dotted',
                    ], 'solid');

                    $this->addNumberParam(__('Title size', 'eventsbyrsquare-core'), 'text_size', 14, 1, 50, 'px');

                    $this->addNumberParam(__('Title line height', 'eventsbyrsquare-core'), 'text_line_height', 16, 1, 100, 'px');

                    $this->addFontWeightParam(__('Title font weight', 'eventsbyrsquare-core'), 'font_weight', 500);

                    $this->addNumberParam(__('Phone number font size', 'eventsbyrsquare-core'), 'phone_number_size', 18, 1, 50, 'px');

                    $this->addNumberParam(__('Phone number line height', 'eventsbyrsquare-core'), 'phone_number_line_height', 19, 1, 100, 'px');

                    $this->addFontWeightParam(__('Phone number font weight', 'eventsbyrsquare-core'), 'phone_number_font_weight', 700);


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

            $dynamicId = "icore-fancy-call-button-el-{$this->helper->uniqueId()}";

            $preparedCss = [];
            $linkAdditionalCss = [];

            $preparedCss[] = 'icore-fancy-call-button-align--' . $alignment;

            if ( $this->helper->isOptionChecked($full_width) ) {
                $preparedCss[] = 'icore-fancy-call-button-size--fillwidth';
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
                '--icore-fancy-call-button-border-r'                => $border_radius . 'px',
                '--icore-fancy-call-button-icon-gap'                => '8px',
                '--icore-fancy-call-button-color-scheme'            => $scheme_color,
                '--icore-fancy-call-button-bg-color'                => $background_color,
                '--icore-fancy-call-button-text-color'              => $text_color,
                '--icore-fancy-call-button-icon-color'              => $icon_color,
                '--icore-fancy-call-button-bg-hvr-color'            => $background_hover_color,
                '--icore-fancy-call-button-text-hvr-color'          => $text_hover_color,
                '--icore-fancy-call-button-icon-hvr-color'          => $icon_hover_color,
                '--icore-fancy-call-button-bordr-width'             => $border_width . 'px',
                '--icore-fancy-call-button-bordr-style'             => $border_style,
                '--icore-fancy-call-button-border-color'            => $border_color,
                '--icore-fancy-call-button-border-hvr-color'        => $border_hover_color,
                '--icore-fancy-call-button-text-size'               => $text_size . 'px',
                '--icore-fancy-call-button-text-line-height'        => $text_line_height . 'px',
                '--icore-fancy-call-button-text-font-wgt'           => $font_weight,
                '--icore-fancy-call-button-phone-num-size'          => $phone_number_size . 'px',
                '--icore-fancy-call-button-phone-num-line-height'   => $phone_number_line_height . 'px',
                '--icore-fancy-call-button-phone-num-font-wgt'      => $phone_number_font_weight,
                '--icore-fancy-call-button-pt'                      => $paddingObj->top,
                '--icore-fancy-call-button-pr'                      => $paddingObj->right,
                '--icore-fancy-call-button-pb'                      => $paddingObj->bottom,
                '--icore-fancy-call-button-pl'                      => $paddingObj->left,
            ]);

            $_link = 'tel:' . $phone_number;
            $linkTarget = '_self';

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-fancy-call-button-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo $styleProps; ?>">
                <a href="<?php echo $_link ?>" class="icore-fancy-call-button-link icore-fancy-call-button-el" role="button" target="<?php echo $linkTarget ?>">
                    <span class="icore-fancy-call-button__content-wrapper">
                        <span class="icore-fancy-call-button__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" class="btn-icon__icon"><path d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z"></path></svg>
                        </span>
                        <div class="icore-fancy-call-button__details">
                            <div class="icore-fancy-call-button__text" data-name="<?php echo $title ?>">
                                <span><?php echo $title ?></span>
                            </div>
                            <div class="icore-fancy-call-button__phonenumber" data-name="<?php echo $phone_number ?>">
                                <span><?php echo $phone_number ?></span>
                            </div>
                        </div>
                    </span>
                </a>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new FancyCallButton();
}
