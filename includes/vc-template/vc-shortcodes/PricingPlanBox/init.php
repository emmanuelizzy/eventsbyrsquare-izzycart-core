<?php

if( ! class_exists('ICorePricingPlanBox') ) {

    class ICorePricingPlanBox extends ICoreWPBakeryShortCodesContainer
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'minimum_fee'   => 2500,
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
                $this->prefix . '_pricing_plan_box',
                $this->vcAssetUrl('pricing-plan-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore_pricing_plan_box';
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
                'name'          => __( 'Pricing Plan Box', 'eventsbyrsquare-core' ),
                'description'   => 'Pricing plan box container shortcode',
                "as_parent"     => array(
                    'only' => 'icore_pricing_plan_box_item',
                ),
                'params'        => $this->loadParam(function() {

                    $this->addNumberParam( __('Minimum Fee', 'eventsbyrsquare-core'), 'minimum_fee', 2500, 50, 1000000, 'USD', [
                        'description' => __('Enter the minimum fee for the pricing plans.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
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

            $randId = $this->helper->uniqueId();
            $dynamicId = "icore-pricing-plan-box-el-{$randId}";
            $jsId = "icore_pplan_box_js_{$randId}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $params['plans'] = [];

            ShortcodeData()->setParam($dynamicId, $params);
            $content = str_replace('[icore_pricing_plan_box_item', '[icore_pricing_plan_box_item parent_id="' . esc_attr($dynamicId) . '"', $content);

            do_shortcode($content);

            $pricingPlanBoxItems = array_map(function($item) {
                $item['favorite'] = $this->helper->toBoolean($item['favorite']);
                return $item;
            },ShortcodeData()->getParam($dynamicId)['plans']);

            $config = [
                'minimum_fee' => $minimum_fee,
                'plans'       => $pricingPlanBoxItems,
            ];

            // add_action('wp_footer', function() use ($jsId, $config) {
            //     echo $this->offCanvaCalculator($jsId, $config);
            // });

            ob_start();
            ?>

            <div id="<?php echo $dynamicId; ?>" class="icore-pricing-plan-box<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>">
                <div class="icore-pricing-plan-box__inner">
                    <?php if( is_array($pricingPlanBoxItems) && count($pricingPlanBoxItems) > 0 ) : ?>
                        <?php foreach( $pricingPlanBoxItems as $key => $plan ) : ?>
                            <div class="icore-pricing-plan-box-item<?php echo $plan['favorite'] ? ' pplan--popular' : ''; ?>" data-idx="<?php echo esc_attr($key) + 1; ?>">
                                <div class="icore-pricing-plan-box-item__header">
                                    <span><?php echo $plan['title'] ?></span>
                                </div>
                                <div class="icore-pricing-plan-box-item__deal"><?php echo $plan['deal'] ?></div>
                                <div class="icore-pricing-plan-box-item__pricing">
                                    <span><?php echo $plan['service_fee'] ?></span>
                                </div>
                                <div class="icore-pricing-plan-box-item__remark"><?php echo $plan['content'] ?></div>
                                <div class="icore-pricing-plan-box-item__action">
                                    <?php echo do_shortcode('[vc_btn title="'. $plan['button_text'] .'" style="flat" color="black" align="left" css=".vc_custom_1764090036474{margin-bottom: 0px !important;}" custom_onclick="true" el_class="icore-igxt-primary-button" custom_onclick_code="$iCore.actions.scheduleAConsultation(this, event);" link="url:%23"]'); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Off canvas calculator
         *
         * @param string $jsId
         * @param array $config
         * @return string
         */
        private function offCanvaCalculator(string $jsId, array $config)
        {
            ob_start();
            ?>
                <igxtelletrust-offcanva-pricing-calculator
                    config="<?php echo htmlspecialchars(json_encode($config), ENT_QUOTES, 'UTF-8'); ?>"
                    elementid="<?php echo esc_attr($jsId); ?>"
                ></igxtelletrust-offcanva-pricing-calculator>
            <?php
            return ob_get_clean();
        }
    }

    new ICorePricingPlanBox();
}
