<?php

if( ! class_exists('ICoreTeamCard') ) {

    class ICoreTeamCard extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'team_id'               => '',
                'enable_button'         => '',

                'card_scheme_color'     => '#024BA4',
                'card_image_tint_color' => '#024BA4',
                'card_clip_color'       => '#f9fbff',
                'card_overlay_bg_color' => 'linear-gradient(180deg, rgba(0, 0, 0, 0) 55.91%, #000000 100%)',
                'team_name_color'       => '#FFFFFF',
                'team_position_color'   => '#FFFFFF',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_team_card',
                $this->vcAssetUrl('team-card.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-team-card';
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
                'name'                      => __( 'iCore Team Card', 'eventsbyrsquare-core' ),
                'description'               => 'Add icore team card to page',
                'params'                    => $this->loadParam(function() {
                    $this->addDropdownParam(__('Team Member', 'eventsbyrsquare-core'), 'team_id', $this->getTeamMemberOptions(), '', [
                        'admin_label' => true,
                        'description' => sprintf(__( 'This requires DT Teams module to work properly. %s', 'eventsbyrsquare-core' ), $this->futherQuestion ),
                    ]);

                    $this->addCheckboxParam(__( 'Show Button', 'eventsbyrsquare-core'), 'enable_button', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', [
                        'description' => __('Detemine if you want to allow the click option that show the button option on the card.', 'eventsbyrsquare-core')
                    ]);

                    // Color Group Settings
                    $this->addColorParam(__('Card Scheme Color', 'eventsbyrsquare-core'), 'card_scheme_color', '#024BA4', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);

                    $this->addColorParam(__('Card Image Tint Color', 'eventsbyrsquare-core'), 'card_image_tint_color', '#024BA4', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);

                    $this->addColorParam(__('Card Clip Background Color', 'eventsbyrsquare-core'), 'card_clip_color', '#f9fbff', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);

                    $this->addColorParam(__('Team Name Color', 'eventsbyrsquare-core'), 'team_name_color', '#FFFFFF', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);

                    $this->addColorParam(__('Team Position Color', 'eventsbyrsquare-core'), 'team_position_color', '#FFFFFF', [
                        'group' => __('Color', 'eventsbyrsquare-core')
                    ]);

                    $this->addTextParam(__('Card overlay background color', 'eventsbyrsquare-core'), 'card_overlay_bg_color', 'linear-gradient(180deg, rgba(0, 0, 0, 0) 55.91%, #000000 100%)', [
                        'group' => __('Color', 'eventsbyrsquare-core')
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

            $dynamicId = "icore-team-card-el-{$this->helper->uniqueId()}";
            $showButton = $this->helper->toBoolean($enable_button);

            $preparedCss = [];

            if ( $showButton ) {
                $preparedCss[] = 'has-anchorable-action';
            }

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            $styleProps = $this->styleProp([
                '--icore-teamcard-scheme-color'         => $card_scheme_color,
                '--icore-teamcard-clip-color'           => $card_clip_color,
                '--icore-teamcard-image-tint-color'     => $card_image_tint_color,
                '--icore-teamcard-overlay-bg-color'     => $card_overlay_bg_color,
                '--icore-teamcard-name-color'           => $team_name_color,
                '--icore-teamcard-position-color'       => $team_position_color,
            ]);

            $team = get_post($team_id);

            ob_start();
            ?>
            <?php if( $team ) : ?>
                <div id="<?php echo $dynamicId; ?>" class="icore-team-card-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                    <div class="icore-team-card__inner">
                        <div class="icore-team-card__data">
                            <div class="icore-team-card__image">
                                <div class="icore-team-card__image-inner">
                                    <?php echo get_the_post_thumbnail($team_id, 'full', ['class' => 'icore-team-card__image-img']); ?>
                                </div>
                            </div>
                            <div class="icore-team-card__info">
                                <div class="icore-team-card__info-header">
                                    <div class="icore-team-card__name"><?php echo $team->post_title; ?></div>
                                    <div class="icore-team-card__position"><?php echo get_post_meta($team_id, '_dt_teammate_options_position', true); ?></div>
                                </div>
                                <div class="icore-team-card__info-body"></div>
                            </div>
                        </div>
                        <div class="icore-team-card__button-popup-detail">
                            <?php if( $showButton ) : ?>
                                <div class="icore-team-card__popup-icon"></div>
                            <?php endif; ?>
                        </div>

                        <template id="<?php echo $dynamicId; ?>-content-temp"><?php echo do_shortcode($team->post_content); ?></template>
                    </div>
                </div>
            <?php else : ?>
                <div class="icore-team-card-empty-container">
                    <span class="icore-team-card-empty__text"><?php echo __('Team member not found.', 'eventsbyrsquare-core'); ?></span>
                </div>
            <?php endif; ?>
            <?php
            return ob_get_clean();
        }

        /**
         * Get all teams taxonomy for dropdown options
         *
         * @return array
         */
        private function getTeamMemberOptions() : array
        {
            $options = array();
            $args = array(
                'post_type'         => 'dt_team',
                'posts_per_page'    => -1,
                'post_status'       => 'publish'
            );

            $custom_posts = get_posts($args);

            if (!empty($custom_posts)) {
                foreach ($custom_posts as $post) {
                    $options[$post->post_title] = $post->ID;
                }
            }

            return $options;
        }
    }

    new ICoreTeamCard();
}
