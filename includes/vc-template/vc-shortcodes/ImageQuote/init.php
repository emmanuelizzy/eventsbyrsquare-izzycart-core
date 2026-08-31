<?php

if( ! class_exists('ImageQuote') ) {

    class ImageQuote extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'image'                     => '',
                'image_2x'                  => '',
                'image_width'               => 674,
                'image_height'              => 613,
                'content_width'             => 620,
                'icon_size'                 => 56,
                'content_padding'           => '40px|40px|40px|40px',
                'image_alignment'           => 'left',
                'content_alignment'         => 'right',
                'content_size'              => '20px|28px|600',

                'background_color'          => '#3858CF',
                'text_color'                => '#FFFFFF',
                'icon_color'                => '#7CCF24',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_image_quote',
                $this->vcAssetUrl('image-quote.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'image-quote';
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
                'name'                      => __( 'Image Quote', 'eventsbyrsquare-core' ),
                'description'               => 'Add image quote element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addImageParam(__('Upload image', 'eventsbyrsquare-core'), 'image', '', ['holder' => 'img', 'class' => 'icore_attach_image']);

                    $this->addImageParam(__('Upload retina image', 'eventsbyrsquare-core'), 'image_2x', '', [
                        'description' => __('Upload the image ensuring the size it twice the size of the image.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Image width', 'eventsbyrsquare-core'), 'image_width', 674, 0, 1400, 'px');

                    $this->addNumberParam(__('Image height', 'eventsbyrsquare-core'), 'image_height', 613, 0, 1400, 'px');

                    $this->addNumberParam(__('Content box width', 'eventsbyrsquare-core'), 'content_width', 620, 0, 1400, 'px');

                    $this->addWysiwygParam(__('Quote', 'eventsbyrsquare-core'), '');

                    $this->addSeparator(__('Alignment Settings', 'eventsbyrsquare-core'));

                    $this->addAlignmentParam(__('Image alignment', 'eventsbyrsquare-core'), 'image_alignment', 'left');

                    $this->addAlignmentParam(__('Content alignment', 'eventsbyrsquare-core'), 'content_alignment', 'right');

                    $this->addSeparator(__('Sizing Settings', 'eventsbyrsquare-core'));

                    $this->addSpacingParam(__('Content padding', 'eventsbyrsquare-core'), 'content_padding', '4px|8px|4px|8px');

                    $this->addFontSizer(__('Content size', 'eventsbyrsquare-core'), 'content_size', '20px|28px|600', [
                        'description' => __('Select the font size, line height and font weight for this title', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Quote icon size', 'eventsbyrsquare-core'), 'icon_size', 56, 0, 500, 'px');


                    // Color Group Settings
                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', '#3858CF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'text_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Icon color', 'eventsbyrsquare-core'), 'icon_color', '#7CCF24', ['group' => __('Color', 'eventsbyrsquare-core')]);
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

            $dynamicId = "image-quote-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            $paddingObj = $this->helper->resolveSpacing($content_padding);
            $sizerObj = $this->helper->resolveFontSizer($content_size);

            $styleProps = $this->styleProp([
                '--image-quote-image-w'             => $image_width . 'px',
                '--image-quote-image-h'             => $image_height . 'px',
                '--image-quote-content-box-w'       => $content_width . 'px',
                '--image-quote-content-bg-color'    => $background_color,
                '--image-quote-content-text-color'  => $text_color,
                '--image-quote-icon-color'          => $icon_color,
                '--image-quote-content-pt'          => $paddingObj->top,
                '--image-quote-content-pr'          => $paddingObj->right,
                '--image-quote-content-pb'          => $paddingObj->bottom,
                '--image-quote-content-pl'          => $paddingObj->left,
                '--image-quote-content-fz'          => $sizerObj->font_size,
                '--image-quote-content-lh'          => $sizerObj->line_height,
                '--image-quote-content-fw'          => $sizerObj->font_weight,
            ]);

            $content = wpb_js_remove_wpautop($content);

            $image = wp_get_attachment_image_src($image, 'full')[0];
            $image2x = wp_get_attachment_image_src($image_2x, 'full')[0];
            $srcsetMultiplier = '2x';

            if ( empty($image_2x) ) {
                $image2x = $image;
                $srcsetMultiplier = '1x';
            }

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="image-quote-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="image-quote__inner">
                    <div class="image-quote__image image-quote__image-align--<?php echo esc_attr($image_alignment) ?>">
                        <figure class="image-quote__image_figure">
                            <div class="image-quote__image_wrapper">
                                <img src="<?php echo $image; ?>" alt="Image quote" srcset="<?php echo $image2x; ?> <?php echo $srcsetMultiplier; ?>">
                            </div>
                        </figure>
                    </div>
                    <div class="image-quote__quote image-quote__quote-align--<?php echo esc_attr($content_alignment) ?>">
                        <span class="image-quote__quote__icon">
                            <svg width="<?php echo esc_attr($icon_size); ?>" height="<?php echo esc_attr($icon_size); ?>" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M46.3191 14C38.4227 14 32.0213 20.4014 32.0213 28.2979C32.0213 31.7961 33.997 38.508 37.383 40.3378M21.2979 14C13.4014 14 7 20.4014 7 28.2979C7 31.7961 8.97568 38.508 12.3617 40.3378M49 34.5532C49 38.5014 45.7993 41.7021 41.8511 41.7021C37.9028 41.7021 34.7021 38.5014 34.7021 34.5532C34.7021 30.6049 37.9028 27.4043 41.8511 27.4043C45.7993 27.4043 49 30.6049 49 34.5532ZM23.9787 34.5532C23.9787 38.5014 20.778 41.7021 16.8298 41.7021C12.8815 41.7021 9.68085 38.5014 9.68085 34.5532C9.68085 30.6049 12.8815 27.4043 16.8298 27.4043C20.778 27.4043 23.9787 30.6049 23.9787 34.5532Z" stroke="<?php echo esc_attr($icon_color); ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span class="image-quote__quote__content"><?php echo $content ?></span>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ImageQuote();
}
