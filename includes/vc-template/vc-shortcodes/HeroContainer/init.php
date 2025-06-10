<?php


if( ! class_exists('HeroContainer') ) {

    class HeroContainer extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'title'                             => __('Hero title', 'igxhealth-core'),
                'content_alignment'                 => 'bottom',
                'enable_overlay'                    => '_yes',
                'overlay_background'                => 'linear-gradient(180deg, rgba(32, 65, 102, 0) 0%, #061930 100%)',
                'title_gap'                         => 24,
                'content_gap'                       => 24,
                'hero_container_height'             => 884,
                'hero_container_padding'            => '112px|64px|112px|64px',
                'enable_button'                     => '_yes',
                'button_link'                       => '',
                'button_text'                       => __('Get Started', 'igxhealth-core'),
                'button_padding'                    => '12px|32px|12px|32px',
                'button_background_color'           => '#000000',
                'button_text_color'                 => '#FFFFFF',
                'button_hover_background_color'     => '#000000',
                'button_hover_text_color'           => '#FFFFFF',
                'button_border_radius'              => 4,

                'image'                             => '',
                'image_2x'                          => '',

                'sec_image'                         => '',
                'sec_image_2x'                      => '',
                'sec_card_title'                    => __('Credit Application', 'igxhealth-core'),
                'sec_check_icon'                    => 'remixicons-checkbox-circle-fill',
                'sec_check_icon_size'               => 40,
                'sec_card_title_size'               => '18px|27px|700',
                'sec_image_border_radius'           => 16,
                'sec_card_border_radius'            => 16,
                'sec_card_padding'                  => '24px|24px|24px|24px',
                'sec_check_card_bg_color'           => '#FFFFFF',
                'sec_card_title_color'              => '#000000',
                'sec_check_icon_color'              => '#7CCF24',
                'sec_image_border_color'            => 'rgba(0, 0, 0, 0.1)',
                'sec_card_inner_shadow_color'       => 'rgba(0, 0, 0, 0.2)',
                'sec_card_drop_shadow_color'        => 'rgba(0, 0, 0, 0.3)',
                'sec_card_shimmer_color_1'          => 'rgba(0, 0, 0, 0.08)',
                'sec_card_shimmer_color_2'          => 'rgba(0, 0, 0, 0.16)',
                'sec_card_shimmer_color_3'          => 'rgba(0, 0, 0, 0.05)',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_hero_container',
                $this->vcAssetUrl('hero-container.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'rpay-hero-container';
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
                'name'                      => __( 'RPay Hero Container', 'igxhealth-core' ),
                'description'               => 'Add remedialpay hero container to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__('Hero heading', 'igxhealth-core'), 'title', '', ['admin_label' => false]);

                    $this->addWysiwygParam(__('Hero content', 'igxhealth-core'), __('Hero content here...', 'igxhealth-core'));

                    $this->addDropdownParam(__('Content alignment', 'igxhealth-core'), 'content_alignment', [
                        __('Top', 'igxhealth-core')       => 'top',
                        __('Middle', 'igxhealth-core')    => 'middle',
                        __('Bottom', 'igxhealth-core')    => 'bottom',
                    ], 'bottom');

                    $this->addSeparator(__('Overlay Settings', 'igxhealth-core'));

                    $this->addCheckboxParam(__('Enable overlay', 'igxhealth-core'), 'enable_overlay', [
                        __('Yes', 'igxhealth-core')  => '_yes',
                    ], '_yes');

                    $this->addTextareaParam(__('Overlay background color', 'igxhealth-core'), 'overlay_background', 'linear-gradient(180deg, rgba(32, 65, 102, 0) 0%, #061930 100%)', [
                        'depedency' => [
                            'element'   => 'enable_overlay',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addSeparator(__('Gap Settings', 'igxhealth-core'));

                    $this->addNumberParam(__('Title gap', 'igxhealth-core'), 'title_gap', 24, 0, 500, 'px');

                    $this->addNumberParam(__('Content gap', 'igxhealth-core'), 'content_gap', 24, 0, 500, 'px');

                    $this->addNumberParam(__('Container height', 'igxhealth-core'), 'hero_container_height', 884, 400, 2000, 'px');

                    $this->addSpacingParam(__('Container padding', 'igxhealth-core'), 'hero_container_padding', '112px|64px|112px|64px');

                    $this->addSeparator(__('Button Settings', 'igxhealth-core'));

                    $this->addCheckboxParam(__('Enable button', 'igxhealth-core'), 'enable_button', [
                        __('Yes', 'igxhealth-core')  => '_yes',
                    ], '_yes');

                    $this->addLinkParam(__('Button link', 'igxhealth-core'), 'button_link', '', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addTextParam(__('Button text', 'igxhealth-core'), 'button_text', __('Get Started', 'igxhealth-core'), [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addSpacingParam(__('Button padding', 'igxhealth-core'), 'button_padding', '12px|32px|12px|32px', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addColorParam(__('Button background color', 'igxhealth-core'), 'button_background_color', '#000000', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addColorParam(__('Button background color (Hover)', 'igxhealth-core'), 'button_hover_background_color', '#000000', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addColorParam(__('Button text color', 'igxhealth-core'), 'button_text_color', '#FFFFFF', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addColorParam(__('Button text color (Hover)', 'igxhealth-core'), 'button_hover_text_color', '#FFFFFF', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    $this->addNumberParam(__('Button border radius', 'igxhealth-core'), 'button_border_radius', 4, 0, 100, 'px', [
                        'depedency' => [
                            'element'   => 'enable_button',
                            'value'     => '_yes'
                        ]
                    ]);

                    // Main Image Group Settings
                    $this->addImageParam(__('Upload image', 'igxhealth-core'), 'image', '', [
                        'holder'    => 'img',
                        'class'     => 'icore_attach_image',
                        'group'     => __('Main Image', 'igxhealth-core'),
                    ]);

                    $this->addImageParam(__('Upload retina image', 'igxhealth-core'), 'image_2x', '', [
                        'group'     => __('Main Image', 'igxhealth-core'),
                        'description' => __('Upload the image ensuring the size it twice the size of the image.', 'igxhealth-core'),
                    ]);


                    // Secondary Image Group Settings
                    $this->addImageParam(__('Upload image', 'igxhealth-core'), 'sec_image', '', [
                        'holder'    => 'img',
                        'class'     => 'icore_attach_image',
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addImageParam(__('Upload retina image', 'igxhealth-core'), 'sec_image_2x', '', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                        'description' => __('Upload the image ensuring the size it twice the size of the image.', 'igxhealth-core'),
                    ]);

                    $this->addTextParam(__('Card title', 'igxhealth-core'), 'sec_card_title', __('Credit Application', 'igxhealth-core'), [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addIconManagerParam(__('Icon', 'igxhealth-core'), 'sec_card_icon', 'remixicons-checkbox-circle-fill', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                        'description' => __('Select an icon from the list.', 'igxhealth-core'),
                    ]);

                    $this->addSeparator(__('Size Settings', 'igxhealth-core'), '', __('Secondary Image', 'igxhealth-core'));

                    $this->addNumberParam(__('Icon size', 'igxhealth-core'),'sec_card_icon_size', 40, 12, 512, 'px', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addFontSizer(__('Card title size', 'igxhealth-core'),'sec_card_title_size', '18px|27px|700', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addSpacingParam(__('Card padding', 'igxhealth-core'),'sec_card_padding', '24px|24px|24px|24px', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addNumberParam(__('Card border radius', 'igxhealth-core'),'sec_card_border_radius', 16, 0, 100, 'px', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addNumberParam(__('Card image border radius', 'igxhealth-core'),'sec_image_border_radius', 16, 0, 100, 'px', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addSeparator(__('Color Settings', 'igxhealth-core'), '', __('Secondary Image', 'igxhealth-core'));

                    $this->addColorParam(__('Card background color', 'igxhealth-core'), 'sec_check_card_bg_color', '#FFFFFF', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Card title color', 'igxhealth-core'), 'sec_card_title_color', '#000000', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Card icon color', 'igxhealth-core'), 'sec_check_icon_color', '#7CCF24', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Image border color', 'igxhealth-core'), 'sec_image_border_color', 'rgba(0, 0, 0, 0.1)', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Card inner shadow color', 'igxhealth-core'), 'sec_card_inner_shadow_color', 'rgba(0, 0, 0, 0.2)', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Card drop shadow color', 'igxhealth-core'), 'sec_card_drop_shadow_color', 'rgba(0, 0, 0, 0.3)', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addSeparator(__('Shimmer Color Settings', 'igxhealth-core'), '', __('Secondary Image', 'igxhealth-core'));

                    $this->addColorParam(__('Card shimmer color 1', 'igxhealth-core'), 'sec_card_shimmer_color_1', 'rgba(0, 0, 0, 0.08)', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Card shimmer color 2', 'igxhealth-core'), 'sec_card_shimmer_color_2', 'rgba(0, 0, 0, 0.16)', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);

                    $this->addColorParam(__('Card shimmer color 3', 'igxhealth-core'), 'sec_card_shimmer_color_3', 'rgba(0, 0, 0, 0.05)', [
                        'group'     => __('Secondary Image', 'igxhealth-core'),
                    ]);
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

            if ( empty($image) || empty($sec_image) ) {
                return;
            }

            $dynamicId = "hero-container-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'rpay-hero-container__content-align--' . $content_alignment;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $enableOverlay = $this->helper->isOptionChecked($enable_overlay);
            $enableButton = $this->helper->isOptionChecked($enable_button);

            if ( $enableOverlay ) {
                $preparedCss[] = 'overlay-enabled';
            }

            if ( $enableButton ) {
                $preparedCss[] = 'button-enabled';
            }

            $preparedCss = implode(" ", $preparedCss);

            $hcPaddingObj = $this->helper->resolveSpacing($hero_container_padding);
            $buttonPaddingObj = $this->helper->resolveSpacing($button_padding);
            $cardTitleSizerObj = $this->helper->resolveFontSizer($sec_card_title_size);

            $styleProperties = [
                '--hero-c-heading-mb'       => $title_gap . 'px',
                '--hero-c-subheading-mb'    => $content_gap . 'px',
                '--hero-c-height'           => $hero_container_height . 'px',
                '--hero-c-card-title-fz'    => $cardTitleSizerObj->font_size,
                '--hero-c-card-title-lh'    => $cardTitleSizerObj->line_height,
                '--hero-c-card-title-fw'    => $cardTitleSizerObj->font_weight,
                '--hero-c-pt'               => $hcPaddingObj->top,
                '--hero-c-pr'               => $hcPaddingObj->right,
                '--hero-c-pb'               => $hcPaddingObj->bottom,
                '--hero-c-pl'               => $hcPaddingObj->left,
            ];

            if ( $enableButton ) {
                $styleProperties = array_merge($styleProperties, [
                    '--hero-c-button-pt'                => $buttonPaddingObj->top,
                    '--hero-c-button-pr'                => $buttonPaddingObj->right,
                    '--hero-c-button-pb'                => $buttonPaddingObj->bottom,
                    '--hero-c-button-pl'                => $buttonPaddingObj->left,
                    '--hero-c-button-bg-color'          => $button_background_color,
                    '--hero-c-button-bg-hvr-color'      => $button_hover_background_color,
                    '--hero-c-button-text-color'        => $button_text_color,
                    '--hero-c-button-text-hvr-color'    => $button_hover_text_color,
                    '--hero-c-button-border-r'          => $button_border_radius . 'px',
                ]);
            }

            $styleProps = $this->styleProp($styleProperties);

            $content = wpb_js_remove_wpautop($content);

            $mainImage = wp_get_attachment_image_src($image, 'full')[0];
            $mainImage2x = wp_get_attachment_image_src($image_2x, 'full')[0];
            $srcsetMultiplier = '2x';

            $secondaryImage = wp_get_attachment_image_src($sec_image, 'full')[0];
            $secondaryImage2x = wp_get_attachment_image_src($sec_image_2x, 'full')[0];

            if ( empty($image_2x) ) {
                $mainImage2x = $mainImage;
                $secondaryImage2x = $secondaryImage;
                $srcsetMultiplier = '1x';
            }

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="rpay-hero-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="rpay-hero-container__inner">
                    <div class="rpay-hero-container__bg" style="background: #000000 url('<?php echo esc_attr($mainImage2x) ?>') center / cover no-repeat;">
                        <div style="height:884px;"></div>
                    </div>
                    <?php if( $enableOverlay ) : ?>
                        <div class="rpay-hero-container__overlay" style="--hero-c-overlay-bg:<?php echo esc_attr($overlay_background);?>;"></div>
                    <?php endif; ?>
                    <div class="rpay-hero-container__content">
                        <div class="rpay-hero-container__content__inner">
                            <div class="rpay-hero-container__content-left">
                                <h2 class="rpay-hero-container__content-heading"><?php echo $title; ?></h2>
                                <p class="rpay-hero-container__content-subheading"><?php echo $content ?></p>
                                <?php if( $enableButton && $this->helper->buildLink($button_link)->url ) : ?>
                                    <a <?php echo $this->helper->renderLinkAttributes($button_link); ?> class="rpay-hero-container__content-link"><?php echo $button_text; ?></a>
                                <?php endif; ?>
                            </div>
                            <div class="rpay-hero-container__content-right"><?php echo $this->renderSecondaryImage($params); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        private function renderSecondaryImage(array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $secondaryImage = wp_get_attachment_image_src($sec_image, 'full')[0];
            $secondaryImage2x = wp_get_attachment_image_src($sec_image_2x, 'full')[0];
            $srcsetMultiplier = '2x';

            if ( empty($image_2x) ) {
                $secondaryImage2x = $secondaryImage;
                $srcsetMultiplier = '1x';
            }

            $containerStyleProp = $this->styleProp([
                '--hero-c-container-pb'             => '18px',
            ]);

            $titleSizer = $this->helper->resolveFontSizer($sec_card_title_size);
            $cardPadding = $this->helper->resolveSpacing($sec_card_padding);

            $cardStyleProp = $this->styleProp([
                '--hero-c-check-icon-size'          => $sec_check_icon_size . 'px',
                '--hero-c-card-width'               => '264px',
                '--hero-c-card-pt'                  => $cardPadding->top,
                '--hero-c-card-pr'                  => $cardPadding->right,
                '--hero-c-card-pb'                  => $cardPadding->bottom,
                '--hero-c-card-pl'                  => $cardPadding->left,
                '--hero-c-card-title-fz'            => $titleSizer->font_size,
                '--hero-c-card-title-lh'            => $titleSizer->line_height,
                '--hero-c-card-title-fw'            => $titleSizer->font_weight,
                '--hero-c-card-bg-color'            => $sec_check_card_bg_color,
                '--hero-c-card-title-color'         => $sec_card_title_color,
                '--hero-c-card-icon-color'          => $sec_check_icon_color,
                '--hero-c-card-inner-shadow-color'  => $sec_card_inner_shadow_color,
                '--hero-c-card-drop-shadow-color'   => $sec_card_drop_shadow_color,
            ]);

            $imageStyleProp = $this->styleProp([
                '--hero-c-image-border-r'       => $sec_image_border_radius . 'px',
                '--hero-c-image-border-w'       => '1px',
                '--hero-c-image-border-style'   => 'solid',
                '--hero-c-image-width'          => '221.37px',
                '--hero-c-image-height'         => '200px',
                '--hero-c-image-border-color'   => $sec_image_border_color,
            ]);

            $shimmerStyleProp = $this->styleProp([
                '--hero-c-shimmer-border-radius'   => '50px',
                '--hero-c-shimmer-color-scheme-1'  => $sec_card_shimmer_color_1,
                '--hero-c-shimmer-color-scheme-2'  => $sec_card_shimmer_color_2,
                '--hero-c-shimmer-color-scheme-3'  => $sec_card_shimmer_color_3,
            ]);

            ob_start();
            ?>
            <div class="image-text-overlap-container" style="<?php echo esc_attr($containerStyleProp); ?>">
                <div class="image-text-overlap__image" style="<?php echo esc_attr($imageStyleProp); ?>">
                    <figure class="image-text-overlap__image-figure">
                        <img src="<?php echo $secondaryImage ?>" alt="" srcset="<?php echo $secondaryImage2x; ?> <?php echo $srcsetMultiplier; ?>">
                    </figure>
                </div>
                <div class="image-text-overlap__card" style="<?php echo esc_attr($cardStyleProp); ?>">
                    <div class="image-text-overlap__card__inner">
                        <div class="image-text-overlap__card-header">
                            <h3 class="image-text-overlap__card-heading"><?php echo $sec_card_title; ?></h3>
                            <div class="image-text-overlap__card-icon"><?php echo $this->helper->renderIcon($sec_check_icon); ?></div>
                        </div>
                        <div class="image-text-overlap__card-content">
                            <div class="image-text-overlap__card-shimmer" style="<?php echo esc_attr($shimmerStyleProp); ?>">
                                <div class="image-text-overlap__card-shimmer__left">
                                    <div class="image-text-overlap__shimmer shimmer--circle" style="--shimmer-width:40px;--shimmer-height:40px;background: var(--hero-c-shimmer-color-scheme-1);"></div>
                                </div>
                                <div class="image-text-overlap__card-shimmer__right">
                                    <div class="image-text-overlap__shimmer shimmer--rectangle shimmer--rounded" style="--shimmer-width:93px;--shimmer-height:16px;background: var(--hero-c-shimmer-color-scheme-2);"></div>
                                    <div class="image-text-overlap__shimmer-group">
                                        <div class="image-text-overlap__shimmer shimmer--rectangle shimmer--rounded" style="--shimmer-width:61px;--shimmer-height:16px;background: var(--hero-c-shimmer-color-scheme-3);"></div>
                                        <div class="image-text-overlap__shimmer shimmer--rectangle shimmer--rounded" style="--shimmer-width:50px;--shimmer-height:16px;background: var(--hero-c-shimmer-color-scheme-3);"></div>
                                    </div>
                                    <div class="image-text-overlap__shimmer-group">
                                        <div class="image-text-overlap__shimmer shimmer--rectangle shimmer--rounded" style="--shimmer-width:61px;--shimmer-height:16px;background: var(--hero-c-shimmer-color-scheme-3);"></div>
                                        <div class="image-text-overlap__shimmer shimmer--rectangle shimmer--rounded" style="--shimmer-width:50px;--shimmer-height:16px;background: var(--hero-c-shimmer-color-scheme-3);"></div>
                                        <div class="image-text-overlap__shimmer shimmer--rectangle shimmer--rounded" style="--shimmer-width:54px;--shimmer-height:16px;background: var(--hero-c-shimmer-color-scheme-3);"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new HeroContainer();
}
