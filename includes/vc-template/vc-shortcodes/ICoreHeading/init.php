<?php

if( ! class_exists('ICoreHeading') ) {

    class ICoreHeading extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'source'        => 'custom',
                'text'          => __('This is custom heading element', 'igxhealth-core'),
                'link'          => '',
                'text_align'    => 'left',
                'element_tag'   => 'h1',

                'font_size'     => 'clamp(50px,5.5vmax,80px)',
                'line_height'   => '1.3',
                'text_color'    => '#000000',
                'font_weight'   => 700,

                'font_size_tl'     => 'clamp(50px,5.5vmax,80px)',
                'line_height_tl'   => '1.3',
                'text_color_tl'    => '#000000',
                'font_weight_tl'   => 700,

                'font_size_tp'     => 'clamp(50px,5.5vmax,80px)',
                'line_height_tp'   => '1.3',
                'text_color_tp'    => '#000000',
                'font_weight_tp'   => 700,

                'font_size_ml'     => 'clamp(50px,5.5vmax,80px)',
                'line_height_ml'   => '1.3',
                'text_color_ml'    => '#000000',
                'font_weight_ml'   => 700,

                'font_size_mp'     => 'clamp(50px,5.5vmax,80px)',
                'line_height_mp'   => '1.3',
                'text_color_mp'    => '#000000',
                'font_weight_mp'   => 700,

                'section_id'    => '',
                'extracss'      => '',

                'css'           => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_heading',
                $this->vcAssetUrl('icore-heading.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-heading';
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
                'name'                      => __( 'iCore Heading', 'igxhealth-core' ),
                'description'               => 'Add icore heading element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addDropdownParam(__('Source', 'igxhealth-core'), 'source', [
                        __('Custom Text', 'igxhealth-core')          => 'custom',
                        __('Page or Post Title', 'igxhealth-core')   => 'page_title',
                    ], 'custom');

                    $this->addTextareaParam(__('Text', 'igxhealth-core'), 'text', __('This is custom heading element', 'igxhealth-core'), [
                        'admin_label' => true,
                        'dependency' => [
                            'element' => 'source',
                            'value'   => ['custom'],
                        ]
                    ]);

                    $this->addLinkParam(__('URL (Link)', 'igxhealth-core'), 'link', '', [
                        'description' => __('Add a link to the heading', 'igxhealth-core'),
                    ]);

                    $this->addTextAlignmentParam(__('Text align', 'igxhealth-core'), 'text_align', 'left', [
                        'admin_label' => true,
                    ]);

                    $this->addDropdownParam(__('Element tag', 'igxhealth-core'), 'element_tag', [
                        __('H1', 'igxhealth-core')           => 'h1',
                        __('H2', 'igxhealth-core')           => 'h2',
                        __('H3', 'igxhealth-core')           => 'h3',
                        __('H4', 'igxhealth-core')           => 'h4',
                        __('H5', 'igxhealth-core')           => 'h5',
                        __('H6', 'igxhealth-core')           => 'h6',
                        __('Paragraph', 'igxhealth-core')    => 'p',
                        __('DIV', 'igxhealth-core')          => 'div',
                    ], 'h1');


                    // Typography Group Settings
                    $this->addTextParam(__('Font Size', 'igxhealth-core'), 'font_size', 'clamp(50px,5.5vmax,80px)', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addTextParam(__('Line Height', 'igxhealth-core'), 'line_height', '1.3', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addColorParam(__('Text color', 'igxhealth-core'), 'text_color', '#000000', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addFontWeightParam(__('Font weight'), 'font_weight', 700, [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);


                    $this->addSeparator(__('Tablet (Landscape) - max width 1024px', 'igxhealth-core'), '', __('Typography', 'igxhealth-core'));


                    $this->addTextParam(__('Font Size', 'igxhealth-core'), 'font_size_tl', 'clamp(50px,5.5vmax,80px)', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addTextParam(__('Line Height', 'igxhealth-core'), 'line_height_tl', '1.3', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addColorParam(__('Text color', 'igxhealth-core'), 'text_color_tl', '#000000', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addFontWeightParam(__('Font weight'), 'font_weight_tl', 700, [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);


                    $this->addSeparator(__('Tablet (Portrait) - max width 800px', 'igxhealth-core'), '', __('Typography', 'igxhealth-core'));


                    $this->addTextParam(__('Font Size', 'igxhealth-core'), 'font_size_tp', 'clamp(50px,5.5vmax,80px)', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addTextParam(__('Line Height', 'igxhealth-core'), 'line_height_tp', '1.3', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addColorParam(__('Text color', 'igxhealth-core'), 'text_color_tp', '#000000', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addFontWeightParam(__('Font weight'), 'font_weight_tp', 700, [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);


                    $this->addSeparator(__('Mobile (Landscape) - max width 767px', 'igxhealth-core'), '', __('Typography', 'igxhealth-core'));

                    $this->addTextParam(__('Font Size', 'igxhealth-core'), 'font_size_ml', 'clamp(50px,5.5vmax,80px)', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addTextParam(__('Line Height', 'igxhealth-core'), 'line_height_ml', '1.3', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addColorParam(__('Text color', 'igxhealth-core'), 'text_color_ml', '#000000', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addFontWeightParam(__('Font weight'), 'font_weight_ml', 700, [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addSeparator(__('Mobile (Portrait) - max width 599px', 'igxhealth-core'), '', __('Typography', 'igxhealth-core'));

                    $this->addTextParam(__('Font Size', 'igxhealth-core'), 'font_size_mp', 'clamp(50px,5.5vmax,80px)', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addTextParam(__('Line Height', 'igxhealth-core'), 'line_height_mp', '1.3', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addColorParam(__('Text color', 'igxhealth-core'), 'text_color_mp', '#000000', [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

                    $this->addFontWeightParam(__('Font weight'), 'font_weight_mp', 700, [
                        'group' => __('Typography', 'igxhealth-core')
                    ]);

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

            $dynamicId = "icore-heading-el-{$this->helper->uniqueId()}";

            $preparedCss = [];
            $linkAdditionalCss = [];

            $preparedCss[] = 'icore-heading-align--' . $text_align;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);
            $linkAdditionalCss = implode(" ", $linkAdditionalCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $styleProps = $this->styleProp([
                '--icore-heading-fz'            => $font_size,
                '--icore-heading-lh'            => $line_height,
                '--icore-heading-fw'            => $font_weight,
                '--icore-heading-text-color'    => $text_color,
            ]);

            $actualHeading = $text;
            if ( $source === 'page_title' ) {
                $actualHeading = get_the_title();
            }

            ob_start();
            ?>
            <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="icore-heading-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <?php if( $link ) : ?>
                    <a <?php echo $this->helper->renderLinkAttributes($link); ?> class="icore-heading__link<?php echo (!empty($linkAdditionalCss)) ? ' '. esc_attr($linkAdditionalCss) : ''; ?>">
                <?php endif; ?>

                <<?php echo $element_tag ?>><?php echo $actualHeading; ?></<?php echo $element_tag ?>>

                <?php if( $link ) : ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Handle inline styling for the shortcode.
         *
         * @param string $elementId
         * @param array $params
         * @return string
         */
        private function renderInlineStyling(string $elementId, array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $styling = "
                @media screen and (max-width: 1024px) {
                    #$elementId {
                        --icore-heading-fz: $font_size_tl !important;
                        --icore-heading-lh: $line_height_tl !important;
                        --icore-heading-fw: $font_weight_tl !important;
                        --icore-heading-text-color: $text_color_tl !important;
                    }
                }
                @media screen and (max-width: 800px) {
                    #$elementId {
                        --icore-heading-fz: $font_size_tp !important;
                        --icore-heading-lh: $line_height_tp !important;
                        --icore-heading-fw: $font_weight_tp !important;
                        --icore-heading-text-color: $text_color_tp !important;
                    }
                }
                @media screen and (max-width: 767px) {
                    #$elementId {
                        --icore-heading-fz: $font_size_ml !important;
                        --icore-heading-lh: $line_height_ml !important;
                        --icore-heading-fw: $font_weight_ml !important;
                        --icore-heading-text-color: $text_color_ml !important;
                    }
                }
                @media screen and (max-width: 599px) {
                    #$elementId {
                        --icore-heading-fz: $font_size_mp !important;
                        --icore-heading-lh: $line_height_mp !important;
                        --icore-heading-fw: $font_weight_mp !important;
                        --icore-heading-text-color: $text_color_mp !important;
                    }
                }
            ";

            return ICoreSanitizer::sanitizeCSS($styling);
        }
    }

    new ICoreHeading();
}
