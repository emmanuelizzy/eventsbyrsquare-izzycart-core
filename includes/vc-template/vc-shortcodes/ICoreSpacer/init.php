<?php

if( ! class_exists('ICoreSpacer') ) {

    class ICoreSpacer extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'height'        => '10px',
                'height_tab_v'  => '',
                'height_tab_h'  => '',
                'height_mob_v'  => '',
                'height_mob_h'  => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-spacer';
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
                'name'                      => __( 'Spacer / Gap', 'izzycart-core' ),
                'description'               => 'Adjust space between components.',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addTextParam(__("<i class='dashicons dashicons-desktop'></i> Desktop", 'izzycart-core'), 'height', '10px', [
                        'description' => __('Enter empty space height (Note: CSS measurement units allowed).', 'izzycart-core'),
                        'class' => 'vc_col-xs-12',
                        'admin_label'      => true,
                    ]);

                    $this->addTextParam(__("<i class='dashicons dashicons-tablet'></i> Tablet", 'izzycart-core'), 'height_tab_v', '', [
                        'description' => __('Tablet height for vertical orientation. Enter empty space height (Note: CSS measurement units allowed).', 'izzycart-core'),
                        'edit_field_class' => 'vc_col-xs-6 vc_column',
                        'admin_label'      => true,
                    ]);
                    $this->addTextParam(__("<i class='dashicons dashicons-tablet' style='transform: rotate(90deg);'></i> Tablet", 'izzycart-core'), 'height_tab_h', '', [
                        'description' => __('Tablet height for horizontal orientation. Enter empty space height (Note: CSS measurement units allowed).', 'izzycart-core'),
                        'edit_field_class' => 'vc_col-xs-6 vc_column',
                        'admin_label'      => true,
                    ]);
                    $this->addTextParam(__("<i class='dashicons dashicons-smartphone'></i> Mobile", 'izzycart-core'), 'height_mob_v', '', [
                        'description' => __('Mobile height for vertical orientation. Enter empty space height (Note: CSS measurement units allowed).', 'izzycart-core'),
                        'edit_field_class' => 'vc_col-xs-6 vc_column',
                        'admin_label'      => true,
                    ]);
                    $this->addTextParam(__("<i class='dashicons dashicons-smartphone' style='transform: rotate(90deg);'></i> Mobile", 'izzycart-core'), 'height_mob_h', '', [
                        'description' => __('Mobile height for horizontal orientation. Enter empty space height (Note: CSS measurement units allowed).', 'izzycart-core'),
                        'edit_field_class' => 'vc_col-xs-6 vc_column',
                        'admin_label'      => true,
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

            $dynamicId = "icore-spacer-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss = implode(" ", $preparedCss);

            ob_start();
            ?>
            <div id="<?php echo esc_attr($dynamicId); ?>" class="icore-spacer-element<?php echo (!empty($preparedCss)) ? ' '. esc_attr($preparedCss) : ''; ?>">
                <span iCoreHidden>
                    <style type="text/css" id="<?php echo esc_attr($dynamicId); ?>-css"><?php echo $this->renderInlineStyling(esc_attr($dynamicId), $params); ?></style>
                </span>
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
                .icore-spacer-element {
                    display: flex;
                }
            ";

            $styling .= "
                #{$elementId} {
                    height: $height;
                }
            ";

            if ( !empty($height_mob_v) ) {
                $styling .= "
                    @media screen and (max-width: 767px) and (orientation: portrait) {
                        #{$elementId} {
                            height: $height_mob_v;
                        }
                    }
                ";
            }

            if ( !empty($height_mob_h) ) {
                $styling .= "
                    @media screen and (max-width: 767px) and (orientation: landscape) {
                        #{$elementId} {
                            height: $height_mob_h;
                        }
                    }
                ";
            }

            if ( !empty($height_tab_v) ) {
                $styling .= "
                    @media screen and (min-width: 768px) and (max-width: 1024px) and (orientation: portrait) {
                        #{$elementId} {
                            height: $height_tab_v;
                        }
                    }
                ";
            }

            if ( !empty($height_tab_h) ) {
                $styling .= "
                    @media screen and (min-width: 768px) and (max-width: 1024px) and (orientation: landscape) {
                        #{$elementId} {
                            height: $height_tab_h;
                        }
                    }
                ";
            }

            return ICoreSanitizer::sanitizeCSS($styling);
        }
    }

    new ICoreSpacer();
}
