<?php

if( ! class_exists('ICoreTextBlock') ) {

    class ICoreTextBlock extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'color'         => '#000000',
                'alignment'     => 'left',
                'size'          => '16px|21px|400',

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
            //
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-text-block';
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
                'name'                      => __( 'ICore Text Block', 'izzycart-core' ),
                'description'               => 'A block of text with WYSIWYG editor',
                'wrapper_class'             => 'icore_wpb_content_element clearfix',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addWysiwygParam(__('Text', 'izzycart-core'), '<p>' . esc_html__( 'I am text block. Click edit button to change this text. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'js_composer' ) . '</p>', [
                        'group'     => __( 'General', 'izzycart-core' ),
                        'holder'        => 'div',
                        'class'         => 'icore_text_block_content_holder',
                    ]);

                    $this->addAlignmentParam(__('Alignment', 'izzycart-core'), 'alignment', 'left');

                    $this->addColorParam(__('Color', 'izzycart-core'), 'color', '#000000', []);

                    $this->addFontSizer(__('Size', 'izzycart-core'), 'size', '16px|21px|400', [
                        'description' => __('Select the font size, line height and font weight for this title', 'izzycart-core'),
                    ]);

                    $this->addSectionIdParam('', [
                        'group' => __( 'General', 'izzycart-core' ),
                    ]);

                    $this->addExtraCssParam('',  [
                        'group' => __( 'General', 'izzycart-core' ),
                    ]);

                    $this->addDesignOptionParam([
                        'value' => [
                            'margin-bottom' => '35px'
                        ]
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

            $dynamicId = "icore-text-block-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'icore-info-box-align--' . $alignment;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $styleProps = $this->styleProp([
                '--icore-text-color'    => $color,
            ]);

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-text-block-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo $styleProps; ?>">
                <div class="icore-text-block-container__wrap">
                    <?php echo wpautop(do_shortcode($content)); ?>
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

            $sizerObj = $this->helper->resolveFontSizer($size);

            $css = "
                .icore-text-block-container {
                    margin-bottom: 35px;
                }
                #{$dynamicId} > .icore-text-block-container__wrap {
                    color: var(--icore-text-color);
                    font-size: {$sizerObj->font_size};
                    line-height: {$sizerObj->line_height};
                    font-weight: {$sizerObj->font_weight};
                }
                #{$dynamicId}.icore-text-block-container.icore-info-box-align--left {
                    text-align: left;
                }
                #{$dynamicId}.icore-text-block-container.icore-info-box-align--center {
                    text-align: center;
                }
                #{$dynamicId}.icore-text-block-container.icore-info-box-align--right {
                    text-align: right;
                }
                #{$dynamicId}.icore-text-block-container.icore-info-box-align--justify {
                    text-align: justify;
                }
            ";

            return ICoreSanitizer::sanitizeCSS($css);
        }
    }

    new ICoreTextBlock();
}
