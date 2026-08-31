<?php

if( ! class_exists('ICoreHeroBox') ) {

    class ICoreHeroBox extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'backgrnd_color'    => '#000000',
                'backgrnd_img'      => '',
                'backgrnd_size'     => 'cover',
                'backgrnd_repeat'   => 'no-repeat',
                'backgrnd_position' => 'center center',
                'enable_union'      => '_yes',
                'union_bg_color'    => '#000000',
                'union_bg_size'     => 'contain',
                'union_bg_repeat'   => 'no-repeat',
                'union_bg_position' => 'center left',
                'union_opacity'     => 0.4,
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
                $this->prefix . '_hero_box',
                $this->vcAssetUrl('hero-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_hero_box';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            if ( !defined( 'WPB_VC_VERSION' ) ) {
                return;
            }

            $this->vcMapper( array(
                'name'          => __( 'iCore Hero Box', 'eventsbyrsquare-core' ),
                'description'   => 'Hero box container shortcode',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName}"
                ), // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'        => $this->loadParam(function() {

                    $this->addColorParam(__( 'Background Color', 'eventsbyrsquare-core' ), 'backgrnd_color', '#000000', [
                        'description' => __( 'Select background color for this hero box.', 'eventsbyrsquare-core' ),
                        'admin_label' => true,
                    ]);

                    $this->addImageParam(__( 'Background Image', 'eventsbyrsquare-core' ), 'backgrnd_img', '', [
                        'description' => __( 'Select background image for this hero box.', 'eventsbyrsquare-core' ),
                        'holder'      => 'img',
                        'class'       => 'icore_attach_image',
                    ]);

                    $this->addBackgroundSizeParam(__( 'Background Size', 'eventsbyrsquare-core' ), 'backgrnd_size', 'cover');

                    $this->addBackgroundRepeatParam(__( 'Background Repeat', 'eventsbyrsquare-core' ), 'backgrnd_repeat', 'no-repeat');

                    $this->addTextParam(__( 'Background Position', 'eventsbyrsquare-core' ), 'backgrnd_position', 'center center', [
                        'description' => __( 'Enter background position (e.g., center center, top left, etc.)', 'eventsbyrsquare-core' ),
                    ]);

                    $this->addCheckboxParam(__('Enable Union Overlay', 'eventsbyrsquare-core'), 'enable_union', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '_yes');

                    // Union Overlay Settings Group
                    $this->addColorParam(__( 'Union Background Color', 'eventsbyrsquare-core' ), 'union_bg_color', '#000000', [
                        'description' => __( 'Select background color for the union overlay.', 'eventsbyrsquare-core' ),
                        'group'       => __( 'Union Overlay Settings', 'eventsbyrsquare-core' ),
                        'admin_label' => false,
                    ]);

                    $this->addBackgroundSizeParam(__( 'Union Background Size', 'eventsbyrsquare-core' ), 'union_bg_size', 'contain', [
                        'group' => __( 'Union Overlay Settings', 'eventsbyrsquare-core' ),
                    ]);

                    $this->addBackgroundRepeatParam(__( 'Union Background Repeat', 'eventsbyrsquare-core' ), 'union_bg_repeat', 'no-repeat', [
                        'group' => __( 'Union Overlay Settings', 'eventsbyrsquare-core' ),
                    ]);

                    $this->addTextParam(__( 'Union Background Position', 'eventsbyrsquare-core' ), 'union_bg_position', 'center left', [
                        'description' => __( 'Enter union background position (e.g., center center, top left, etc.)', 'eventsbyrsquare-core' ),
                        'group'       => __( 'Union Overlay Settings', 'eventsbyrsquare-core' ),
                    ]);

                    $this->addNumberParam(__( 'Union Opacity', 'eventsbyrsquare-core' ), 'union_opacity', 0.4, 0, 1, '', [
                        'description' => __( 'Set the opacity for the union overlay (0 to 1).', 'eventsbyrsquare-core' ),
                        'group'       => __( 'Union Overlay Settings', 'eventsbyrsquare-core' ),
                    ]);

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();

                    // Design Options Group Settings
                    $this->addDesignOptionParam();
                }),
                "js_view" => 'VcColumnView'
            ) );
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null)
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $dynamicId = "icore-hero-box-el-{$this->helper->uniqueId()}";

            $preparedCss = array();

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>

            <style type="text/css"><?php echo $this->renderStyling($dynamicId, $params); ?></style>
            <div id="<?php echo $dynamicId; ?>" class="icore_hero_box<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div class="wf-wrap">
                    <div class="wf-container-main">
                        <?php echo do_shortcode($content); ?>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render inline styles
         *
         * @param string $dynamicId
         * @param array $params
         * @return string
         */
        private function renderStyling(string $dynamicId, array $params): string
        {
            if (is_array($params) && count($params)) {
                extract($params);
            }

            $css = "
                #{$dynamicId} {
                    background-color: {$backgrnd_color};
                }
            ";

            if ( !empty($backgrnd_img) ) {
                $imageUrl = wp_get_attachment_image_src($backgrnd_img, 'full')[0];
                $css .= "
                    #{$dynamicId} {
                        background-image: url('{$imageUrl}');
                        background-size: {$backgrnd_size};
                        background-repeat: {$backgrnd_repeat};
                        background-position: {$backgrnd_position};
                    }
                ";
            }

            if ( $this->helper->toBoolean($enable_union) ) {
                $unionImageUrl = $this->vcAssetUrl('union.png');
                $css .= "
                    #{$dynamicId}:before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background-color: {$union_bg_color};
                        background-image: url('{$unionImageUrl}');
                        background-size: {$union_bg_size};
                        background-repeat: {$union_bg_repeat};
                        background-position: {$union_bg_position};
                        opacity: {$union_opacity};
                    }
                ";
            }

            return ICoreSanitizer::sanitizeCSS($css);
        }
    }

    new ICoreHeroBox();
}
