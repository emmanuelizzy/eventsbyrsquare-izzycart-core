<?php

if( ! class_exists('ICoreMarqueeScroller') ) {

    class ICoreMarqueeScroller extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'direction'  => 'left',
                'fade_edges' => '_yes',
                'gap'        => 0,
                'duration'   => 40,
                'section_id' => '',
                'extracss'   => '',
                'css'        => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_marquee_scroller',
                $this->vcAssetUrl('marquee-scroller.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_marquee_scroller';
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
                'name'          => __( 'iCore Marquee Scroller', 'eventsbyrsquare-core' ),
                'description'   => 'Marquee scroller container shortcode',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName},vc_row"
                ), // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'        => $this->loadParam(function() {

                    $this->addDropdownParam(__('Direction', 'eventsbyrsquare-core'), 'direction', [
                        __('- Select -', 'eventsbyrsquare-core')    => '',
                        __('Left to Right', 'eventsbyrsquare-core') => 'left',
                        __('Right to Left', 'eventsbyrsquare-core') => 'right',
                    ], 'left');

                    $this->addCheckboxParam(__('Fade Edges', 'eventsbyrsquare-core'), 'fade_edges', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '_yes');

                    $this->addNumberParam(__('Gap (px)', 'eventsbyrsquare-core'), 'gap', 0, 0, 100, 'px', [
                        'description' => __('Set gap between items in pixels.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Scroll Speed', 'eventsbyrsquare-core'), 'duration', 40, 10, 200, 's', [
                        'description' => __('The speed for the scroll in seconds. The minimum allows speed is 10s and the maxium allowed speed is 200s. The lower the number the faster the scroll', 'eventsbyrsquare-core'),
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

            $dynamicId = "icore-marquee-scroller-{$this->helper->uniqueId()}";

            $preparedCss = array();

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            if ( $this->helper->toBoolean($fade_edges) ) {
                $preparedCss[] = "izzycart-marquee-scroller--fadeEdges";
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $cssProperties = [
                '--icore-marquee-scroller-item-gap' => "{$gap}px",
                '--icore-marquee-scroller-anim-duration' => "{$duration}s",
            ];

            if ( strtolower($direction) === 'left' ) {
                $cssProperties['--icore-marquee-scroller-anim-direction'] = 'forwards';
            } else {
                $cssProperties['--icore-marquee-scroller-anim-direction'] = 'reverse';
            }


            $styleProps = $this->styleProp($cssProperties);

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="izzycart-marquee-scroller<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" data-direction="<?php echo $direction; ?>" style="<?php echo $styleProps; ?>">
                <div class="izzycart-marquee-scroller__inner">
                    <?php echo do_shortcode($content); ?>
                </div>
            </div>
            <span iCoreHidden>
                <script type="text/javascript"><?php echo $this->compileScript($dynamicId); ?></script>
            </span>
            <?php
            return ob_get_clean();
        }

        /**
         * Shortcode inline script
         *
         * @param string $dynamicId
         * @return string
         */
        public function compileScript($dynamicId)
        {
            return ICoreSanitizer::sanitizeJS("document.addEventListener('DOMContentLoaded', function(){
                window.\$iCore.actions.initMarquee('{$dynamicId}');
            });");
        }
    }

    new ICoreMarqueeScroller();
}
