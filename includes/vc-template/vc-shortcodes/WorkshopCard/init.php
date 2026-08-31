<?php

if( ! class_exists('WorkshopCard') ) {

    class WorkshopCard extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'project_id'               => '',

                'card_scheme_color'     => '#024BA4',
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
                $this->prefix . '_workshop_card',
                $this->vcAssetUrl('workshop-card.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-workshop-card';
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
                'name'                      => __( 'iCore Workshop Card', 'eventsbyrsquare-core' ),
                'description'               => 'Add icore workshop card to page',
                'params'                    => $this->loadParam(function() {
                    $this->addDropdownParam(__('Team Member', 'eventsbyrsquare-core'), 'project_id', $this->getProjectMemberOptions(), '', [
                        'admin_label' => true,
                        'description' => sprintf(__( 'This requires DT Portfolio module to work properly. %s', 'eventsbyrsquare-core' ), $this->futherQuestion ),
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

            $dynamicId = "icore-workshop-card-el-{$this->helper->uniqueId()}";
            $showButton = false;

            $preparedCss = [];

            if ( $showButton ) {
                $preparedCss[] = 'has-anchorable-action';
            }

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            $styleProps = $this->styleProp([
                '--icore-workshopcard-scheme-color'         => $card_scheme_color,
                '--icore-workshopcard-clip-color'           => $card_clip_color,
                '--icore-workshopcard-overlay-bg-color'     => $card_overlay_bg_color,
                '--icore-workshopcard-name-color'           => $team_name_color,
                '--icore-workshopcard-position-color'       => $team_position_color,
            ]);

            $project = get_post($project_id);

            ob_start();
            ?>
            <?php if( $project ) : ?>
                <div id="<?php echo $dynamicId; ?>" class="icore-workshop-card-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                    <div class="icore-workshop-card__inner">
                        <div class="icore-workshop-card__post-thumbnail">
                            <?php echo get_the_post_thumbnail($project_id, 'full', ['class' => 'icore-workshop-card__image-img']); ?>
                        </div>
                        <div class="icore-workshop-card__content">
                            <div class="icore-workshop-card__title"><?php echo $project->post_title; ?></div>
                            <div class="icore-workshop-card__categories"></div>
                        </div>
                        <a href="<?php echo get_permalink($project_id);?>" class="icore-workshop-card__link"></a>
                    </div>
                </div>
            <?php else : ?>
                <div class="icore-workshop-card-empty-container">
                    <span class="icore-workshop-card-empty__text"><?php echo __('Workshop not found.', 'eventsbyrsquare-core'); ?></span>
                </div>
            <?php endif; ?>
            <?php
            return ob_get_clean();
        }

        /**
         * Get all project taxonomy for dropdown options
         *
         * @return array
         */
        private function getProjectMemberOptions() : array
        {
            $options = array();
            $args = array(
                'post_type'         => 'dt_portfolio',
                'posts_per_page'    => -1,
                'post_status'       => 'publish',
                'fields'            => 'ids'
            );

            $custom_posts = get_posts($args);

            if (!empty($custom_posts)) {
                foreach ($custom_posts as $postId) {
                    $options[get_the_title($postId)] = $postId;
                }
            }

            return $options;
        }
    }

    new WorkshopCard();
}
