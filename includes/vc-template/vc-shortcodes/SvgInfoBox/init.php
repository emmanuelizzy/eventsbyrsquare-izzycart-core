<?php

if( ! class_exists('SvgInfoBox') ) {

    class SvgInfoBox extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'svg_icon'                  => 'default',
                'svg_icon_size'             => 40,
                'heading'                   => '',

                'icon_alignment'            => 'left',
                'heading_alignment'         => 'left',
                'content_alignment'         => 'left',
                'heading_size'              => '24px|33.6px|600',
                'content_size'              => '16px|24px|400',
                'heading_color'             => '#000000',
                'content_color'             => '#000000',
                'icon_color'                => '#000000',
                'icon_bottom_gap'           => 24,
                'heading_bottom_gap'        => 24,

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
                $this->prefix . '_svginfo_box',
                $this->vcAssetUrl('svg-info-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'svg-info-box';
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

            $svgIconManager = SVGIconManager::getInstance();

            $this->vcMapper([
                'name'                      => __( 'SVG Info Box', 'eventsbyrsquare-core' ),
                'description'               => 'Add SVG info box element to page',
                'params'                    => $this->loadParam(function() use ($svgIconManager) {
                    // General Group Settings
                    $this->addDropdownParam(__('Icon', 'eventsbyrsquare-core'), 'svg_icon', $svgIconManager->toWPBakeryVCOptions(), 'default', [
                        'description' => sprintf(__('Select SVG available from the list. Note that (SC) means the icon is a single color icon and (MC) is multi color. %s', 'eventsbyrsquare-core'), $this->futherQuestion),
                    ]);

                    $this->addNumberParam(__('Icon size', 'eventsbyrsquare-core'), 'svg_icon_size', 40, 16, 512, 'px', [
                        'description' => __('Select the icon size.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addTextParam(__('Heading', 'eventsbyrsquare-core'), 'heading', '', ['admin_label' => true]);

                    $this->addWysiwygParam(__('Content', 'eventsbyrsquare-core'), '');


                    // Typography Group Settings
                    $this->addAlignmentParam(__('Icon alignment', 'eventsbyrsquare-core'), 'icon_alignment', 'left', [
                        'group' => __('Typography', 'eventsbyrsquare-core')
                    ]);

                    $this->addAlignmentParam(__('Heading alignment', 'eventsbyrsquare-core'), 'heading_alignment', 'left', [
                        'group' => __('Typography', 'eventsbyrsquare-core')
                    ]);

                    $this->addAlignmentParam(__('Content alignment', 'eventsbyrsquare-core'), 'content_alignment', 'left', [
                        'group' => __('Typography', 'eventsbyrsquare-core')
                    ]);

                    $this->addSeparator(__('Font Sizes', 'eventsbyrsquare-core'), '', __('Typography', 'eventsbyrsquare-core'));

                    $this->addFontSizer(__('Heading Size', 'eventsbyrsquare-core'), 'heading_size', '24px|33.6px|600', [
                        'group'         => __('Typography', 'eventsbyrsquare-core'),
                        'description'   => __('Select the font size, line height and font weight for this heading', 'eventsbyrsquare-core'),
                    ]);

                    $this->addFontSizer(__('Content Size', 'eventsbyrsquare-core'), 'content_size', '16px|24px|400', [
                        'group'         => __('Typography', 'eventsbyrsquare-core'),
                        'description'   => __('Select the font size, line height and font weight for this content', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSeparator(__('Color', 'eventsbyrsquare-core'), '', __('Typography', 'eventsbyrsquare-core'));

                    $this->addColorParam(__('Heading color', 'eventsbyrsquare-core'), 'heading_color', '#000000', [
                        'group' => __('Typography', 'eventsbyrsquare-core')
                    ]);

                    $this->addColorParam(__('Content color', 'eventsbyrsquare-core'), 'content_color', '#000000', [
                        'group' => __('Typography', 'eventsbyrsquare-core')
                    ]);

                    $this->addColorParam(__('Icon color', 'eventsbyrsquare-core'), 'icon_color', '#000000', [
                        'group' => __('Typography', 'eventsbyrsquare-core')
                    ]);

                    $this->addSeparator(__('Gap Size', 'eventsbyrsquare-core'), '', __('Typography', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Icon bottom gap', 'eventsbyrsquare-core'), 'icon_bottom_gap', 24, 0, 500, 'px', [
                        'group'         => __('Typography', 'eventsbyrsquare-core'),
                        'description'   => __('Select the gap size to be used as the margin bottom for the icon', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Heading bottom gap', 'eventsbyrsquare-core'), 'heading_bottom_gap', 24, 0, 500, 'px', [
                        'group'         => __('Typography', 'eventsbyrsquare-core'),
                        'description'   => __('Select the gap size to be used as the margin bottom for the icon', 'eventsbyrsquare-core'),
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

            $dynamicId = "svg-info-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);
            $headingSizrObj = $this->helper->resolveFontSizer($heading_size);
            $contentSizrObj = $this->helper->resolveFontSizer($content_size);

            $styleProps = $this->styleProp([
                '--svgibox-icon-size'       => $svg_icon_size . 'px',
                '--svgibox-heading-color'   => $heading_color,
                '--svgibox-content-color'   => $content_color,
                '--svgibox-icon-color'      => $icon_color,
                '--svgibox-heading-fz'      => $headingSizrObj->font_size,
                '--svgibox-heading-lh'      => $headingSizrObj->line_height,
                '--svgibox-heading-fw'      => $headingSizrObj->font_weight,
                '--svgibox-content-fz'      => $contentSizrObj->font_size,
                '--svgibox-content-lh'      => $contentSizrObj->line_height,
                '--svgibox-content-fw'      => $contentSizrObj->font_weight,
                '--svgibox-heading-mb'      => $heading_bottom_gap .'px',
                '--svgibox-icon-mb'         => $icon_bottom_gap .'px',
            ]);

            $content = wpb_js_remove_wpautop($content);
            $svgIconManager = SVGIconManager::getInstance();

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="svg-info-box-container<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="svg-info-box__inner">
                    <div class="svg-info-box__icon <?php echo 'svg-info-box__icon-align--' . $icon_alignment; ?>"><?php echo $svgIconManager->get($svg_icon); ?></div>
                    <h3 class="svg-info-box__heading <?php echo 'svg-info-box__heading-align--' . $heading_alignment; ?>"><?php echo $heading; ?></h3>
                    <div class="svg-info-box__content <?php echo 'svg-info-box__content-align--' . $content_alignment; ?>"><?php echo $content; ?></div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new SvgInfoBox();
}
