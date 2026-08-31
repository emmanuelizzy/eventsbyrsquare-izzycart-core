<?php

if( ! class_exists('ICoreImageLoader') ) {

    class ICoreImageLoader extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'logo'                  => '',
                'logo_2x'               => '',
                'alt_text'              => '',
                'image_height'          => 50,
                'alignment'             => 'left',
                'enable_logo_link'      => '',
                'logo_link'             => '',

                'section_id'            => '',
                'extracss'              => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_image_loader',
                $this->vcAssetUrl('icore-image-loader.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-image-loader';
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
                'name'                      => __( 'Image Loader', 'eventsbyrsquare-core' ),
                'description'               => 'Add retina ready image to your page',
                'params'                    => $this->loadParam(function() {

                    $this->addImageParam(__('Logo Image', 'eventsbyrsquare-core'), 'logo', '', ['holder' => 'img', 'class' => 'icore_attach_image']);

                    $this->addImageParam(__('Logo Image (Retina)', 'eventsbyrsquare-core'), 'logo_2x', '', [
                        'description' => __('Upload the image ensuring the size it twice the size of the Logo image.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Alt text', 'eventsbyrsquare-core'), 'alt_text', '', ['admin_label' => false]);

                    $this->addNumberParam(__('Image Height', 'eventsbyrsquare-core'), 'image_height', 50, 0, 1000, 'px', [
                        'description' => __('Set the height of the image. The width is always set to auto', 'eventsbyrsquare-core'),
                    ]);

                    $this->addAlignmentParam(__('Alignment', 'eventsbyrsquare-core'), 'alignment', 'left');

                    $this->addCheckboxParam(__('Enable logo link', 'eventsbyrsquare-core'), 'enable_logo_link', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', [
                        'description' => __( "Determine whether the logo should be linkable or not. {$this->futherQuestion}", 'eventsbyrsquare-core' )
                    ]);

                    $this->addLinkParam(__('Logo Link', 'eventsbyrsquare-core'), 'logo_link', '', [
                        'admin_label'   => false,
                        'dependency'    => [
                            'element'   => 'enable_logo_link',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();
                })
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

            if ( empty($logo) ) {
                return;
            }

            $dynamicId = "icore-image-loader-{$this->helper->uniqueId()}";

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $preparedCss = [];

            $link = "javascript:;";
            $linkTarget = "_self";
            $enableLink = $this->helper->isOptionChecked($enable_logo_link);

            $logoUrl = wp_get_attachment_image_src( $logo, 'full')[0];
            if ( !empty($logo_2x) ) {
                $logoUrl2x = wp_get_attachment_image_src( $logo_2x, 'full')[0];
            } else {
                $logoUrl2x = $logoUrl;
            }

            if ( $enableLink ) {
                $logoLink = vc_build_link($logo_link);
                $link = $logoLink['url'];
                $linkTarget = $logoLink['target'];

                $preparedCss[] = "icore-image-loader--has-link";
            }

            $preparedCss[] = 'icore-image-loader-alignment--' . $alignment;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            $styleProps = $this->styleProp([
                '--icore-image-loader-height'       => $image_height . 'px',
            ]);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-image-loader-container<?php echo (!empty($preparedCss)) ? ' '.esc_attr($preparedCss) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <figure class="icore-image-loader__inner icore_figure">
                    <div class="icore-image-loader__image-wrapper">
                        <?php if( $enableLink ) : ?>
                            <a href="<?php echo $link ?>" target="<?php echo $linkTarget ?>" class="icore-image-loader-image__link">
                        <?php endif; ?>
                            <img class="icore-image-loader__img" alt="<?php echo $alt_text ?>" src="<?php echo $logoUrl ?>" srcset="<?php echo $logoUrl2x ?> 2x" />
                        <?php if( $enableLink ) : ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </figure>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreImageLoader();
}
