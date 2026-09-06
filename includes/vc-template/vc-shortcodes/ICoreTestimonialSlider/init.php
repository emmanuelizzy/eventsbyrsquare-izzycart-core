<?php

if ( ! class_exists('ICoreTestimonialSlider') ) {

    class ICoreTestimonialSlider extends ICoreWPBakeryShortcode
    {
        private const ALLOWED_ORDERBY = [
            'date',
            'title',
            'ID',
            'modified',
            'rand',
        ];

        private static bool $overlaysQueued = false;

        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'source'                 => 'all',
                'category'               => '',
                'order'                  => 'desc',
                'orderby'                => 'date',
                'total_to_show'          => 20,
                'slider_transition'      => 'fade',
                'slider_speed'           => 500,
                'slider_autoplay'        => '',
                'slider_autoplay_speed'  => 5000,
                'slider_pause_hover'     => 'yes',
                'slider_infinite'        => '',
                'quote_font'             => '18px|28px|400',
                'author_font'            => '16px|24px|600',
                'position_font'          => '15px|22px|400',
                'quote_author_gap'       => 32,
                'quote_color'            => '#1a1a1a',
                'author_color'           => '#000000',
                'position_color'         => '#1a1a1a',
                'link_color'             => '#CBA318',
                'arrow_color'            => '#000000',
                'section_id'             => '',
                'extracss'               => '',
                'css'                    => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_register_style(
                $this->prefix . '_icore_testimonial_slider',
                $this->vcAssetUrl('icore-testimonial-slider.min.css'),
                [],
                '1.2.9'
            );

            wp_register_script(
                $this->prefix . '_icore_testimonial_slider_js',
                $this->vcAssetUrl('icore-testimonial-slider.min.js'),
                [
                    'jquery',
                    $this->prefix . '-slickjs',
                    $this->prefix . '-app-js',
                    $this->prefix . '-plyr-js',
                    $this->prefix . '-wavesurfer-js',
                ],
                '1.2.9',
                true
            );

            wp_localize_script($this->prefix . '_icore_testimonial_slider_js', 'iCoreTestimonialSlider', [
                'plyrIconUrl' => IzzycartCore()->plugin_url() . 'lib/plyr/plyr.svg',
            ]);
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-testimonial-slider';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            if ( !defined('WPB_VC_VERSION') ) {
                return;
            }

            $this->registerAutocomplete();

            $sliderGroup = __('Slider', 'eventsbyrsquare-core');

            $this->vcMapper([
                'name'        => __('ICore Testimonial Slider', 'eventsbyrsquare-core'),
                'description' => 'Quote slider with WhatsApp, audio, and video overlays',
                'params'      => $this->loadParam(function () use ($sliderGroup) {
                    $this->addDropdownParam(__('Show', 'eventsbyrsquare-core'), 'source', [
                        __('All testimonials', 'eventsbyrsquare-core')            => 'all',
                        __('Testimonials from categories', 'eventsbyrsquare-core') => 'category',
                    ], 'all', [
                        'admin_label' => true,
                    ]);

                    $this->addParam('autocomplete', 'category', [
                        'heading'     => __('Choose testimonial categories', 'eventsbyrsquare-core'),
                        'settings'    => [
                            'multiple'   => true,
                            'min_length' => 0,
                        ],
                        'save_always' => true,
                        'description' => __('Leave empty to show every testimonial. Accepts category ID, title, or slug.', 'eventsbyrsquare-core'),
                        'dependency'  => [
                            'element' => 'source',
                            'value'   => ['category'],
                        ],
                    ]);

                    $this->addDropdownParam(__('Order', 'eventsbyrsquare-core'), 'order', [
                        __('Ascending', 'eventsbyrsquare-core')  => 'asc',
                        __('Descending', 'eventsbyrsquare-core') => 'desc',
                    ], 'desc');

                    $this->addDropdownParam(__('Order by', 'eventsbyrsquare-core'), 'orderby', [
                        __('Date', 'eventsbyrsquare-core')     => 'date',
                        __('Name', 'eventsbyrsquare-core')     => 'title',
                        __('ID', 'eventsbyrsquare-core')       => 'ID',
                        __('Modified', 'eventsbyrsquare-core') => 'modified',
                        __('Random', 'eventsbyrsquare-core')   => 'rand',
                    ], 'date');

                    $this->addNumberParam(__('Total Number To Show', 'eventsbyrsquare-core'), 'total_to_show', 20, 1, 50, '', [
                        'description' => __('How many testimonials to load into the slider.', 'eventsbyrsquare-core'),
                        'admin_label' => true,
                    ]);

                    $this->addDropdownParam(__('Transition', 'eventsbyrsquare-core'), 'slider_transition', [
                        __('Fade', 'eventsbyrsquare-core')  => 'fade',
                        __('Slide', 'eventsbyrsquare-core') => 'slide',
                    ], 'fade', [
                        'group'       => $sliderGroup,
                        'description' => __('How one quote moves to the next.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Transition speed', 'eventsbyrsquare-core'), 'slider_speed', 500, 100, 2000, 'ms', [
                        'group'       => $sliderGroup,
                        'description' => __('How long the fade or slide animation takes.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addCheckboxParam(__('Autoplay', 'eventsbyrsquare-core'), 'slider_autoplay', [
                        __('Yes', 'eventsbyrsquare-core') => 'yes',
                    ], '', [
                        'group'       => $sliderGroup,
                        'description' => __('Automatically advance to the next testimonial.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Autoplay speed', 'eventsbyrsquare-core'), 'slider_autoplay_speed', 5000, 1000, 20000, 'ms', [
                        'group'       => $sliderGroup,
                        'description' => __('How long each quote stays on screen before advancing.', 'eventsbyrsquare-core'),
                        'dependency'  => [
                            'element' => 'slider_autoplay',
                            'value'   => ['yes'],
                        ],
                    ]);

                    $this->addCheckboxParam(__('Pause on hover', 'eventsbyrsquare-core'), 'slider_pause_hover', [
                        __('Yes', 'eventsbyrsquare-core') => 'yes',
                    ], 'yes', [
                        'group'       => $sliderGroup,
                        'dependency'  => [
                            'element' => 'slider_autoplay',
                            'value'   => ['yes'],
                        ],
                    ]);

                    $this->addCheckboxParam(__('Infinite loop', 'eventsbyrsquare-core'), 'slider_infinite', [
                        __('Yes', 'eventsbyrsquare-core') => 'yes',
                    ], '', [
                        'group'       => $sliderGroup,
                        'description' => __('Jump from the last quote back to the first.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSeparator(__('Spacing', 'eventsbyrsquare-core'));
                    $this->addNumberParam(__('Quote to author gap', 'eventsbyrsquare-core'), 'quote_author_gap', 32, 0, 200, 'px', [
                        'description' => __('Space between the testimonial text and the author name.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSeparator(__('Font sizes', 'eventsbyrsquare-core'));
                    $this->addFontSizer(__('Quote', 'eventsbyrsquare-core'), 'quote_font', '18px|28px|400');
                    $this->addFontSizer(__('Author name', 'eventsbyrsquare-core'), 'author_font', '16px|24px|600');
                    $this->addFontSizer(__('Author position', 'eventsbyrsquare-core'), 'position_font', '15px|22px|400');

                    $this->addColorParam(__('Quote color', 'eventsbyrsquare-core'), 'quote_color', '#1a1a1a', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                    ]);
                    $this->addColorParam(__('Author color', 'eventsbyrsquare-core'), 'author_color', '#000000', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                    ]);
                    $this->addColorParam(__('Position color', 'eventsbyrsquare-core'), 'position_color', '#1a1a1a', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                    ]);
                    $this->addColorParam(__('Type link color', 'eventsbyrsquare-core'), 'link_color', '#CBA318', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                    ]);
                    $this->addColorParam(__('Arrow color', 'eventsbyrsquare-core'), 'arrow_color', '#000000', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                    ]);

                    $this->addSectionIdParam();
                    $this->addExtraCssParam();
                    $this->addDesignOptionParam();
                }),
            ]);
        }

        /**
         * {@inheritDoc}
         */
        public function html($params, $atts, $content = null)
        {
            if ( is_array($params) && count($params) ) {
                extract($params);
            }

            $this->enqueueFrontendAssets();
            $this->registerFooterOverlays();

            $dynamicId = "icore-testimonial-slider-{$this->helper->uniqueId()}";
            if ( !empty($section_id) ) {
                $dynamicId = $section_id;
            }

            $preparedCss = [];
            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $cssClass = $this->getShortcodeCssClass($css, $atts);
            $quoteFz = $this->helper->resolveFontSizer($quote_font);
            $authorFz = $this->helper->resolveFontSizer($author_font);
            $positionFz = $this->helper->resolveFontSizer($position_font);

            $styleProps = $this->styleProp([
                '--icore-ts-quote-fs'     => $quoteFz->font_size,
                '--icore-ts-quote-lh'     => $quoteFz->line_height,
                '--icore-ts-quote-fw'     => $quoteFz->font_weight,
                '--icore-ts-author-fs'    => $authorFz->font_size,
                '--icore-ts-author-lh'    => $authorFz->line_height,
                '--icore-ts-author-fw'    => $authorFz->font_weight,
                '--icore-ts-position-fs'  => $positionFz->font_size,
                '--icore-ts-position-lh'  => $positionFz->line_height,
                '--icore-ts-position-fw'  => $positionFz->font_weight,
                '--icore-ts-quote-color'  => $quote_color,
                '--icore-ts-author-color' => $author_color,
                '--icore-ts-pos-color'    => $position_color,
                '--icore-ts-link-color'   => $link_color,
                '--icore-ts-arrow-color'  => $arrow_color,
                '--icore-ts-quote-gap'    => max(0, (int) ($quote_author_gap ?? 32)) . 'px',
            ]);

            $testimonials = $this->getTestimonials($params);

            if ( empty($testimonials) ) {
                $preparedCss[] = 'icore-testimonial-slider--empty';
            }

            $slickSettings = wp_json_encode([
                'fade'          => ($slider_transition ?? 'fade') === 'fade',
                'speed'         => max(100, (int) ($slider_speed ?? 500)),
                'autoplay'      => ($slider_autoplay ?? '') === 'yes',
                'autoplaySpeed' => max(1000, (int) ($slider_autoplay_speed ?? 5000)),
                'pauseOnHover'  => ($slider_pause_hover ?? 'yes') === 'yes',
                'infinite'      => ($slider_infinite ?? '') === 'yes',
            ], JSON_UNESCAPED_SLASHES);

            $preparedCss = implode(' ', $preparedCss);

            ob_start();
            ?>
            <div
                id="<?php echo esc_attr($dynamicId); ?>"
                class="icore-testimonial-slider-container<?php echo $preparedCss ? ' ' . esc_attr($preparedCss) : ''; ?><?php echo $cssClass ? ' ' . esc_attr($cssClass) : ''; ?>"
                data-icore-testimonial-slider
                data-slick-settings="<?php echo esc_attr((string) $slickSettings); ?>"
                style="<?php echo esc_attr($styleProps); ?>"
            >
                <div class="icore-testimonial-slider">
                    <?php if ( !empty($testimonials) ) : ?>
                        <div class="icore-testimonial-slider__viewport">
                            <div class="icore-testimonial-slider__track">
                                <?php foreach ( $testimonials as $index => $item ) : ?>
                                    <?php echo $this->renderSlide($item, $index); ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php if ( count($testimonials) > 1 ) : ?>
                            <div class="icore-testimonial-slider__nav">
                                <button type="button" class="icore-testimonial-slider__arrow icore-testimonial-slider__arrow--prev" aria-label="<?php echo esc_attr__('Previous testimonial', 'eventsbyrsquare-core'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                                </button>
                                <button type="button" class="icore-testimonial-slider__arrow icore-testimonial-slider__arrow--next" aria-label="<?php echo esc_attr__('Next testimonial', 'eventsbyrsquare-core'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        private function enqueueFrontendAssets(): void
        {
            wp_enqueue_style($this->prefix . '-slickcss');
            wp_enqueue_script($this->prefix . '-slickjs');
            wp_enqueue_style($this->prefix . '-plyr-css');
            wp_enqueue_script($this->prefix . '-plyr-js');
            wp_enqueue_script($this->prefix . '-wavesurfer-js');
            wp_enqueue_style($this->prefix . '_icore_testimonial_slider');
            wp_enqueue_script($this->prefix . '_icore_testimonial_slider_js');
        }

        private function registerFooterOverlays(): void
        {
            if ( self::$overlaysQueued ) {
                return;
            }

            self::$overlaysQueued = true;
            add_action('wp_footer', [$this, 'printFooterOverlays'], 5);
        }

        public function printFooterOverlays(): void
        {
            echo $this->renderOverlays();
        }

        /**
         * @param array<string, mixed> $params
         * @return array<int, array<string, mixed>>
         */
        private function getTestimonials(array $params): array
        {
            $totalToShow = (int) ($params['total_to_show'] ?? 20);
            $source = ($params['source'] ?? 'all') === 'category' ? 'category' : 'all';
            $orderby = in_array($params['orderby'] ?? 'date', self::ALLOWED_ORDERBY, true) ? $params['orderby'] : 'date';
            $order = strtolower((string) ($params['order'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';

            $args = [
                'post_type'      => 'dt_testimonials',
                'posts_per_page' => $totalToShow > 0 ? $totalToShow : 20,
                'post_status'    => 'publish',
                'orderby'        => $orderby,
                'order'          => $order,
            ];

            if ( $source === 'category' ) {
                $terms = $this->parseIdList($params['category'] ?? '');

                if ( !empty($terms) ) {
                    $field = is_numeric($terms[0]) ? 'term_id' : 'slug';
                    $args['tax_query'] = [
                        [
                            'taxonomy' => 'dt_testimonials_category',
                            'field'    => $field,
                            'terms'    => $terms,
                        ],
                    ];
                }
            }

            $posts = get_posts($args);
            $items = [];

            foreach ( $posts as $post ) {
                $type = TestimonialMediaOptions::getType((int) $post->ID);
                $mediaId = (int) get_post_meta($post->ID, TestimonialMediaOptions::META_MEDIA, true);
                $mediaUrl = $mediaId ? (string) wp_get_attachment_url($mediaId) : '';
                $mediaSize = $this->getAttachmentDimensions($mediaId);

                $items[] = [
                    'id'         => (int) $post->ID,
                    'type'       => $type,
                    'quote'      => $post->post_content,
                    'author'     => $post->post_title,
                    'position'   => (string) get_post_meta($post->ID, '_dt_testimonial_options_position', true),
                    'media_url'  => $mediaUrl,
                    'media_width'=> $mediaSize['width'],
                    'media_height'=> $mediaSize['height'],
                    'duration'   => $this->getAttachmentDuration($mediaId),
                    'transcript' => (string) get_post_meta($post->ID, TestimonialMediaOptions::META_TRANSCRIPT, true),
                    'wa_name'    => (string) get_post_meta($post->ID, TestimonialMediaOptions::META_WA_NAME, true),
                    'wa_message' => (string) get_post_meta($post->ID, TestimonialMediaOptions::META_WA_MESSAGE, true),
                    'wa_reply'   => (string) get_post_meta($post->ID, TestimonialMediaOptions::META_WA_REPLY, true),
                ];
            }

            return $items;
        }

        /**
         * @return array{width: int, height: int}
         */
        private function getAttachmentDimensions(int $attachmentId): array
        {
            if ( $attachmentId < 1 ) {
                return [
                    'width'  => 0,
                    'height' => 0,
                ];
            }

            $meta = wp_get_attachment_metadata($attachmentId);

            return [
                'width'  => !empty($meta['width']) ? (int) $meta['width'] : 0,
                'height' => !empty($meta['height']) ? (int) $meta['height'] : 0,
            ];
        }

        private function getAttachmentDuration(int $attachmentId): string
        {
            if ( $attachmentId < 1 ) {
                return '';
            }

            $meta = wp_get_attachment_metadata($attachmentId);

            if ( !empty($meta['length_formatted']) ) {
                return (string) $meta['length_formatted'];
            }

            if ( !empty($meta['length']) ) {
                $seconds = (int) $meta['length'];
                return sprintf('%d:%02d', (int) floor($seconds / 60), $seconds % 60);
            }

            return '';
        }

        /**
         * @param array<string, mixed> $item
         */
        private function renderSlide(array $item, int $index): string
        {
            $type = $item['type'];
            $payload = wp_json_encode([
                'type'     => $type,
                'author'   => $item['author'],
                'position' => $item['position'],
                'mediaUrl' => $item['media_url'],
                'mediaWidth' => (int) ($item['media_width'] ?? 0),
                'mediaHeight' => (int) ($item['media_height'] ?? 0),
                'duration' => $item['duration'],
                'waName'   => $item['wa_name'] ?: $item['author'],
                'waMessage'=> $item['wa_message'],
                'waReply'  => $item['wa_reply'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            ob_start();
            ?>
            <div
                class="icore-testimonial-slider__slide<?php echo $index === 0 ? ' is-active' : ''; ?>"
                data-slide-index="<?php echo esc_attr((string) $index); ?>"
                <?php if ( $type !== 'quote' ) : ?>
                    data-testimonial-payload="<?php echo esc_attr((string) $payload); ?>"
                <?php endif; ?>
            >
                <div class="icore-testimonial-slider__quote"><?php echo wp_kses_post(wpautop($item['quote'])); ?></div>
                <div class="icore-testimonial-slider__meta">
                    <p class="icore-testimonial-slider__author"><?php echo esc_html($item['author']); ?><?php echo $item['position'] ? ', ' . esc_html($item['position']) : ''; ?></p>
                    <?php echo $this->renderTypeLink($item); ?>
                </div>
                <?php if ( $type !== 'quote' && $item['transcript'] !== '' ) : ?>
                    <textarea class="icore-ts-transcript-data" hidden><?php echo esc_textarea($item['transcript']); ?></textarea>
                <?php endif; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * @param array<string, mixed> $item
         */
        private function renderTypeLink(array $item): string
        {
            $type = $item['type'];

            if ( $type === 'quote' ) {
                return '';
            }

            $label = __('WhatsApp message', 'eventsbyrsquare-core');
            $icon = $this->whatsappIcon();

            if ( $type === 'audio' ) {
                $label = $item['duration']
                    ? sprintf(__('Voice note · %s', 'eventsbyrsquare-core'), $item['duration'])
                    : __('Voice note', 'eventsbyrsquare-core');
                $icon = $this->micIcon();
            }

            if ( $type === 'video' ) {
                $label = __('Watch video testimonial', 'eventsbyrsquare-core');
                $icon = $this->playIcon();
            }

            ob_start();
            ?>
            <button type="button" class="icore-testimonial-slider__type-link" data-testimonial-open="<?php echo esc_attr($type); ?>">
                <span class="icore-testimonial-slider__type-icon" aria-hidden="true"><?php echo $icon; ?></span>
                <span><?php echo esc_html($label); ?></span>
            </button>
            <?php
            return ob_get_clean();
        }

        private function renderOverlays(): string
        {
            ob_start();
            ?>
            <div class="icore-ts-overlays" data-icore-ts-overlays>
            <div class="icore-ts-overlay icore-ts-overlay--video" data-ts-overlay="video" hidden>
                <div class="icore-ts-overlay__backdrop" data-ts-close></div>
                <div class="icore-ts-video is-portrait" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__('Video testimonial', 'eventsbyrsquare-core'); ?>">
                    <button type="button" class="icore-ts-overlay__close" data-ts-close aria-label="<?php echo esc_attr__('Close', 'eventsbyrsquare-core'); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                    <div class="icore-ts-video__player">
                        <video class="icore-ts-video__el" playsinline controls></video>
                    </div>
                    <div class="icore-ts-video__aside">
                        <p class="icore-ts-video__author" data-ts-video-author></p>
                        <p class="icore-ts-video__label"><?php echo esc_html__('Video testimonial', 'eventsbyrsquare-core'); ?></p>
                        <p class="icore-ts-video__transcript-label"><?php echo esc_html__('Transcript', 'eventsbyrsquare-core'); ?></p>
                        <div class="icore-ts-video__transcript" data-ts-video-transcript></div>
                        <div class="icore-ts-video__empty" data-ts-video-empty hidden>
                            <p class="icore-ts-video__empty-title"><?php echo esc_html__('No transcript', 'eventsbyrsquare-core'); ?></p>
                            <p class="icore-ts-video__empty-copy"><?php echo esc_html__('A written transcript is not available for this video.', 'eventsbyrsquare-core'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="icore-ts-overlay icore-ts-overlay--whatsapp" data-ts-overlay="whatsapp" hidden>
                <div class="icore-ts-overlay__backdrop" data-ts-close></div>
                <div class="icore-ts-whatsapp" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__('WhatsApp message', 'eventsbyrsquare-core'); ?>">
                    <div class="icore-ts-whatsapp__stage">
                        <button type="button" class="icore-ts-overlay__close icore-ts-overlay__close--light icore-ts-whatsapp__close" data-ts-close aria-label="<?php echo esc_attr__('Close', 'eventsbyrsquare-core'); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                        <div class="icore-ts-phone">
                            <span class="icore-ts-phone__btn icore-ts-phone__btn--silent" aria-hidden="true"></span>
                            <span class="icore-ts-phone__btn icore-ts-phone__btn--vol-up" aria-hidden="true"></span>
                            <span class="icore-ts-phone__btn icore-ts-phone__btn--vol-down" aria-hidden="true"></span>
                            <span class="icore-ts-phone__btn icore-ts-phone__btn--power" aria-hidden="true"></span>
                            <div class="icore-ts-phone__bezel">
                                <div class="icore-ts-phone__earpiece" aria-hidden="true"></div>
                                <div class="icore-ts-phone__screen">
                                    <div class="icore-ts-phone__status" aria-hidden="true">
                                        <span class="icore-ts-phone__clock" data-ts-wa-clock>09:41</span>
                                        <span class="icore-ts-phone__status-icons">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="12" viewBox="0 0 16 12" fill="currentColor"><rect x="0" y="8" width="2.2" height="4" rx="0.4"/><rect x="3.4" y="5.5" width="2.2" height="6.5" rx="0.4"/><rect x="6.8" y="3" width="2.2" height="9" rx="0.4"/><rect x="10.2" y="0.5" width="2.2" height="11.5" rx="0.4"/></svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="12" viewBox="0 0 14 12" fill="currentColor"><path d="M7 9.2a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4Zm-3.1-2.2a4.4 4.4 0 0 1 6.2 0l-1-1.1a2.9 2.9 0 0 0-4.2 0l-1 1.1Zm-2-2.2a7.3 7.3 0 0 1 10.2 0l-1-1.1a5.8 5.8 0 0 0-8.2 0L1.9 4.8Z"/></svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="12" viewBox="0 0 22 12" fill="none"><rect x="0.6" y="1.2" width="17.6" height="9.6" rx="2" stroke="currentColor" stroke-width="1.2"/><rect x="2.2" y="2.8" width="13.2" height="6.4" rx="1" fill="currentColor"/><rect x="18.8" y="4" width="2" height="4" rx="0.6" fill="currentColor"/></svg>
                                        </span>
                                    </div>
                                    <div class="icore-ts-phone__header">
                                        <span class="icore-ts-phone__back" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                                        </span>
                                        <span class="icore-ts-phone__avatar" data-ts-wa-initial>A</span>
                                        <span class="icore-ts-phone__name" data-ts-wa-name></span>
                                        <span class="icore-ts-phone__actions" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="12" cy="19" r="1.7"/></svg>
                                        </span>
                                    </div>
                                    <div
                                        class="icore-ts-phone__thread"
                                        style="--icore-wa-doodle: url('<?php echo esc_url(IzzycartCore()->plugin_url() . 'images/icore-wa-doodle.svg'); ?>')"
                                    >
                                        <div class="icore-ts-phone__bubble icore-ts-phone__bubble--in" data-ts-wa-message></div>
                                        <div class="icore-ts-phone__bubble icore-ts-phone__bubble--out" data-ts-wa-reply hidden></div>
                                    </div>
                                    <div class="icore-ts-phone__composer" aria-hidden="true">
                                        <span class="icore-ts-phone__composer-field">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                                            <span><?php echo esc_html__('Message', 'eventsbyrsquare-core'); ?></span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                        </span>
                                        <span class="icore-ts-phone__mic">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/></svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="icore-ts-whatsapp__caption"><?php echo esc_html__('WhatsApp message · name masked', 'eventsbyrsquare-core'); ?></p>
                </div>
            </div>

            <div class="icore-ts-sheet" data-ts-overlay="audio" hidden>
                <div class="icore-ts-sheet__backdrop" data-ts-close></div>
                <div class="icore-ts-sheet__panel" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__('Voice note', 'eventsbyrsquare-core'); ?>">
                    <div class="icore-ts-sheet__handle" aria-hidden="true"></div>
                    <button type="button" class="icore-ts-sheet__dismiss" data-ts-close aria-label="<?php echo esc_attr__('Close voice note', 'eventsbyrsquare-core'); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div class="icore-ts-sheet__top">
                        <span class="icore-ts-sheet__avatar" data-ts-audio-initial>M</span>
                        <div>
                            <p class="icore-ts-sheet__name" data-ts-audio-author></p>
                            <p class="icore-ts-sheet__kind"><?php echo esc_html__('Voice note', 'eventsbyrsquare-core'); ?></p>
                        </div>
                    </div>
                    <div class="icore-ts-sheet__player">
                        <button type="button" class="icore-ts-sheet__play" data-ts-audio-toggle aria-label="<?php echo esc_attr__('Play or pause', 'eventsbyrsquare-core'); ?>">
                            <span class="icore-ts-sheet__play-icon" data-ts-audio-play-icon><?php echo $this->playIcon(); ?></span>
                        </button>
                        <div class="icore-ts-sheet__wave" data-ts-audio-wave></div>
                    </div>
                    <p class="icore-ts-sheet__time" data-ts-audio-time>0:00 / 0:00</p>
                    <p class="icore-ts-sheet__missing" data-ts-audio-missing hidden><?php echo esc_html__('Audio file is not attached yet. The transcript is still available below.', 'eventsbyrsquare-core'); ?></p>
                    <div class="icore-ts-sheet__transcript" data-ts-audio-transcript hidden></div>
                </div>
            </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * @param mixed $value
         * @return array<int, string>
         */
        private function parseIdList($value): array
        {
            if ( empty($value) ) {
                return [];
            }

            return array_values(array_filter(array_map('trim', explode(',', (string) $value))));
        }

        private function registerAutocomplete(): void
        {
            $this->maybeLoadThe7Autocomplete();

            $tag = $this->shortcodeName;
            $taxLabel = 'Id: %1$s - Name: %2$s - Slug: %3$s';

            if ( class_exists('The7_VC_Taxonomy_Autocomplete') ) {
                $categoryAutocomplete = new The7_VC_Taxonomy_Autocomplete('dt_testimonials_category', $taxLabel);
                add_filter("vc_autocomplete_{$tag}_category_callback", [$categoryAutocomplete, 'suggester']);
                add_filter("vc_autocomplete_{$tag}_category_render", [$categoryAutocomplete, 'renderer']);
                return;
            }

            add_filter("vc_autocomplete_{$tag}_category_callback", [$this, 'suggestCategories']);
            add_filter("vc_autocomplete_{$tag}_category_render", [$this, 'renderCategorySuggestion']);
        }

        private function maybeLoadThe7Autocomplete(): void
        {
            if ( class_exists('The7_VC_Taxonomy_Autocomplete') ) {
                return;
            }

            $file = trailingslashit(get_template_directory()) . 'inc/shortcodes/includes/class-the7-vc-taxonomy-autocomplete.php';

            if ( file_exists($file) ) {
                require_once $file;
            }
        }

        /**
         * @param string $query
         * @return array<int, array<string, mixed>>
         */
        public function suggestCategories($query): array
        {
            $args = [
                'taxonomy'   => 'dt_testimonials_category',
                'hide_empty' => false,
                'number'     => 20,
            ];

            $query = stripslashes(trim((string) $query));

            if ( $query !== '' ) {
                $args['search'] = $query;
            }

            $terms  = get_terms($args);
            $result = [];

            if ( is_wp_error($terms) ) {
                return $result;
            }

            foreach ( $terms as $term ) {
                $result[] = [
                    'value' => $term->term_id,
                    'label' => sprintf('Id: %s - Name: %s - Slug: %s', $term->term_id, $term->name, $term->slug),
                ];
            }

            return $result;
        }

        /**
         * @param array $entry
         * @return array<string, mixed>|false
         */
        public function renderCategorySuggestion($entry)
        {
            $value = $entry['value'];
            $field = is_numeric($value) ? 'id' : 'slug';
            $term  = get_term_by($field, $value, 'dt_testimonials_category');

            if ( ! $term ) {
                return false;
            }

            return [
                'value' => $term->term_id,
                'label' => sprintf('Id: %s - Name: %s - Slug: %s', $term->term_id, $term->name, $term->slug),
            ];
        }

        private function whatsappIcon(): string
        {
            return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg>';
        }

        private function micIcon(): string
        {
            return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>';
        }

        private function playIcon(): string
        {
            return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
        }
    }

    new ICoreTestimonialSlider();
}
