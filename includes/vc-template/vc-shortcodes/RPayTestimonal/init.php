<?php

require_once __DIR__ . '/DTOs/RPayTestimonialCollection.php';

if( ! class_exists('RPayTestimonial') ) {

    class RPayTestimonial extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'style'                     => 'grid',
                'total_to_show'             => 3,
                'total_per_row'             => 3,
                'gap'                       => 32,
                'content_padding'           => '40px|24px|40px|24px',
                'author_title'              => '16px|24px|600',
                'author_position'           => '16px|24px|400',
                'testimonial_content'       => '20px|28px|600',

                'card_background_color'     => '#FFFFFF',
                'title_color'               => '#000000',
                'position_color'            => '#000000',
                'star_color'                => '#CBA318',
                'content_color'             => '#000000',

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
                $this->prefix . '_rpay_testimonal',
                $this->vcAssetUrl('rpay-testimonal.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'rpay-testimonal';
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
                'name'                      => __( 'RPay Testimonal', 'eventsbyrsquare-core' ),
                'description'               => 'Add testimonial element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addDropdownParam(__('Testimonial style', 'eventsbyrsquare-core'), 'style', [
                        __('Grid style', 'eventsbyrsquare-core')   => 'grid',
                    ], 'grid', ['admin_label' => true]);

                    $this->addNumberParam(__('Total Number To Show', 'eventsbyrsquare-core'), 'total_to_show', 3, 1, 6, '', [
                        'description' => __('Set the total number of testimonial to show.', 'eventsbyrsquare-core'),
                        'admin_label' => true
                    ]);

                    $this->addNumberParam(__('Total Per Row (i.e Column)', 'eventsbyrsquare-core'), 'total_per_row', 3, 1, 6, '', [
                        'description' => __('Set the total number of testimonial to show per row.', 'eventsbyrsquare-core'),
                        'admin_label' => true
                    ]);

                    $this->addSeparator(__('Spacing', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Gap', 'eventsbyrsquare-core'), 'gap', 32, 0, 200, 'px', [
                        'description' => __('Set the gap between each testimonials.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSpacingParam(__('Content padding', 'eventsbyrsquare-core'), 'content_padding', '40px|24px|40px|24px');

                    $this->addSeparator(__('Font sizes', 'eventsbyrsquare-core'));

                    $this->addFontSizer(__('Author name', 'eventsbyrsquare-core'), 'author_title', '16px|24px|600');
                    $this->addFontSizer(__('Author position', 'eventsbyrsquare-core'), 'author_position', '16px|24px|400');
                    $this->addFontSizer(__('Testimonal content', 'eventsbyrsquare-core'), 'testimonial_content', '20px|28px|600');

                    // Color Group Settings
                    $this->addColorParam(
                        __('Card background color', 'eventsbyrsquare-core'),
                        'card_background_color',
                        '#FFFFFF',
                        ['group' => __('Color', 'eventsbyrsquare-core')]
                    );
                    $this->addColorParam(
                        __('Title color', 'eventsbyrsquare-core'),
                        'title_color',
                        '#000000',
                        ['group' => __('Color', 'eventsbyrsquare-core')]
                    );
                    $this->addColorParam(
                        __('Position color', 'eventsbyrsquare-core'),
                        'position_color',
                        '#000000',
                        ['group' => __('Color', 'eventsbyrsquare-core')]
                    );
                    $this->addColorParam(
                        __('Star color', 'eventsbyrsquare-core'),
                        'star_color',
                        '#CBA318',
                        ['group' => __('Color', 'eventsbyrsquare-core')]
                    );
                    $this->addColorParam(
                        __('Content color', 'eventsbyrsquare-core'),
                        'content_color',
                        '#000000',
                        ['group' => __('Color', 'eventsbyrsquare-core')]
                    );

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

            $dynamicId = "rpay-testimonial-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'rpay-testimonial__style--' . $style;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);

            $contentPadding = $this->helper->resolveSpacing($content_padding);

            $autherTitleFz = $this->helper->resolveFontSizer($author_title);
            $authorPositionFz = $this->helper->resolveFontSizer($author_position);
            $contentFz = $this->helper->resolveFontSizer($testimonial_content);

            $styleProps = $this->styleProp([
                '--rpay-testimonial-cols'               =>  $total_per_row,
                '--rpay-testimonial-item-gap'           =>  $gap . 'px',
                '--rpay-testimonial-content-pt'         =>  $contentPadding->top,
                '--rpay-testimonial-content-pr'         =>  $contentPadding->right,
                '--rpay-testimonial-content-pb'         =>  $contentPadding->bottom,
                '--rpay-testimonial-content-pl'         =>  $contentPadding->left,
                '--rpay-testimonial-card-bg-color'      =>  $card_background_color,
                '--rpay-testimonial-title-color'        =>  $title_color,
                '--rpay-testimonial-position-color'     =>  $position_color,
                '--rpay-testimonial-star-color'         =>  $star_color,
                '--rpay-testimonial-content-color'      =>  $content_color,
                '--rpay-testimonial-author-title-fs'    =>  $autherTitleFz->font_size,
                '--rpay-testimonial-author-title-lh'    =>  $autherTitleFz->line_height,
                '--rpay-testimonial-author-title-fw'    =>  $autherTitleFz->font_weight,
                '--rpay-testimonial-author-pos-fs'      =>  $authorPositionFz->font_size,
                '--rpay-testimonial-author-pos-lh'      =>  $authorPositionFz->line_height,
                '--rpay-testimonial-author-pos-fw'      =>  $authorPositionFz->font_weight,
                '--rpay-testimonial-content-fs'         =>  $contentFz->font_size,
                '--rpay-testimonial-content-lh'         =>  $contentFz->line_height,
                '--rpay-testimonial-content-fw'         =>  $contentFz->font_weight,
            ]);

            $testimonials = $this->getTestimonials($params);

            if ( $testimonials->isEmpty() ) {
                $preparedCss[] = 'rpay-testimonial__isEmpty';
            }

            $preparedCss = implode(" ", $preparedCss);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="rpay-testimonial-container<?php echo (!empty($preparedCss)) ? ' '.esc_attr($preparedCss) : ''; ?><?php echo (!empty($cssClass)) ? ' '.esc_attr( $cssClass ) : ''; ?>" style="<?php echo esc_attr($styleProps); ?>">
                <div class="rpay-testimonial__inner">
                    <?php if( $testimonials->isNotEmpty() ) : ?>
                        <?php
                        switch (ICoreStr::lower($style)) {
                            case 'grid':
                                echo $this->renderTestimonialGridStyle($testimonials);
                                break;
                        }
                        ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        private function renderTestimonialGridStyle(RPayTestimonialCollection $testimonials): string
        {
            ob_start();
            ?>
            <?php foreach( $testimonials as $testimonial ) : ?>
                <div class="rpay-testimonial-card-item">
                    <div class="rpay-testimonial-card-item__inner">
                        <?php if( $testimonial->getRating() ) : ?>
                            <?php echo $this->renderStars($testimonial->getRating()) ?>
                        <?php endif; ?>
                        <div class="rpay-testimonial-card-item__body">"<?php echo $testimonial->getContent(); ?>"</div>
                        <div class="rpay-testimonial-card-item__author">
                            <div class="rpay-testimonial-card-item__authorImage">
                                <img
                                    alt="<?php echo $testimonial->author->getName(); ?> avatar"
                                    src="<?php echo $testimonial->author->image->getThumbnailUrl() ?>"
                                    srcset="<?php echo $testimonial->author->image->getFullImageUrl() ?> 2x"
                                />
                            </div>
                            <div class="rpay-testimonial-card-item__authorDetail">
                                <h3 class="rpay-testimonial__author-name"><?php echo $testimonial->author->getName(); ?></h3>
                                <p class="rpay-testimonial__author-position"><?php echo $testimonial->author->getPosition(); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php
            return ob_get_clean();
        }

        private function renderStars(int $rating): string
        {
            ob_start();
            ?>
            <div class="rpay-testimonial-card-item__stars">
                <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                    <?php if( $i <= $rating ) : ?>
                        <span class="rpay-testimonial-card-item__star filled">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12.0006 18.26L4.94715 22.2082L6.52248 14.2799L0.587891 8.7918L8.61493 7.84006L12.0006 0.5L15.3862 7.84006L23.4132 8.7918L17.4787 14.2799L19.054 22.2082L12.0006 18.26Z"></path></svg>
                        </span>
                    <?php else : ?>
                        <span class="rpay-testimonial-card-item__star">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12.0006 18.26L4.94715 22.2082L6.52248 14.2799L0.587891 8.7918L8.61493 7.84006L12.0006 0.5L15.3862 7.84006L23.4132 8.7918L17.4787 14.2799L19.054 22.2082L12.0006 18.26ZM12.0006 15.968L16.2473 18.3451L15.2988 13.5717L18.8719 10.2674L14.039 9.69434L12.0006 5.27502L9.96214 9.69434L5.12921 10.2674L8.70231 13.5717L7.75383 18.3451L12.0006 15.968Z"></path></svg>
                        </span>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Get all the testiminals available
         * @param array $params
         * @return RPayTestimonialCollection
         */
        private function getTestimonials(array $params) : RPayTestimonialCollection
        {
            if ( is_array($params) && count($params) ) {
                extract($params);
            }

            $options = [];

            $customPosts = get_posts([
                'post_type'         => 'dt_testimonials',
                'posts_per_page'    => $total_to_show,
                'post_status'       => 'publish',
                'orderby'           => 'date',
                'order'             => 'DESC',
                'meta_query'        => [
                    [
                        'key'     => '_star_rating',
                        'compare' => 'EXISTS',
                    ],
                    [
                        'key'     => '_dt_testimonial_options_position',
                        'compare' => 'EXISTS',
                    ],
                ],
            ]);

            foreach ($customPosts as $testimonial) {
                $starRating = get_post_meta($testimonial->ID, '_star_rating', true);
                $authorPosition = get_post_meta($testimonial->ID, '_dt_testimonial_options_position', true);

                // Create the featured image DTO
                $featuredImage = FeaturedImageDTO::createFromPostId($testimonial->ID);

                $options[] = RPayTestimonialDTO::make(
                    $testimonial->post_content,
                    RPayTestimonialAuthorDTO::make($testimonial->post_title, $authorPosition, $featuredImage),
                    $starRating
                );
            }

            return new RPayTestimonialCollection($options);
        }
    }

    new RPayTestimonial();
}
