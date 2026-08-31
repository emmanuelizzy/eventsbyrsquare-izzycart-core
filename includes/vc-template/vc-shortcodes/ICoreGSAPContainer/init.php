<?php

if( ! class_exists('ICoreGSAPContainer') ) {

    class ICoreGSAPContainer extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'unique_id'         => '',
                'jsanimator'        => 'none',
                'section_id'        => '',
                'extracss'          => '',
                'css'               => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_gsap_container';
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
                'name'          => __( 'iCore GSAP Container', 'eventsbyrsquare-core' ),
                'description'   => 'Wrap Elements in icore-gsap xscoll container',
                "as_parent"     => array(
                    'except' => "{$this->shortcodeName}"
                ), // Use only|except attributes to limit child shortcodes (separate multiple values with comma)
                'params'        => $this->loadParam(function() {

                    // Animation Group Settings
                    $this->addTextParam(__('Animator Section Unique ID', 'eventsbyrsquare-core'), 'unique_id', '', [
                        'admin_label'   => true,
                        'group'         => __('Animation', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Animator Class name', 'eventsbyrsquare-core'), 'jsanimator', '', [
                        'admin_label'   => true,
                        'group'         => __('Animation', 'eventsbyrsquare-core')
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

            $isUniqueIdSet = true;

            if (empty($unique_id)) {
                $isUniqueIdSet = false;
            }

            $dynamicId = "icore-gsap-container-el-{$this->helper->uniqueId()}";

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

            <?php if( $isUniqueIdSet ) : ?>
                <div id="<?php echo $dynamicId; ?>" data-animator-uid="<?php echo $unique_id; ?>" data-animator="<?php echo $jsanimator ?>" class="icore_gsap_container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                    <?php echo do_shortcode($content); ?>
                </div>
            <?php else : ?>
                <div class="icore-shortcode-warning">
                    <span class="icore-shortcode-warning__text"><?php echo __('GSAP container must have unique ID set.', 'eventsbyrsquare-core'); ?></span>
                </div>
            <?php endif; ?>

            <?php
            return ob_get_clean();
        }
    }

    new ICoreGSAPContainer();
}
