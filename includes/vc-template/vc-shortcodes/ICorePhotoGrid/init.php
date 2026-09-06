<?php

if ( ! class_exists('ICorePhotoGrid') ) {

    class ICorePhotoGrid extends ICoreWPBakeryShortcode
    {
        private const VISIBLE_COUNT = 9;

        private const ALLOWED_ORDERBY = [
            'date',
            'title',
            'ID',
            'modified',
            'rand',
        ];

        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'source'            => 'category',
                'posts'             => '',
                'category'          => '',
                'order'             => 'desc',
                'orderby'           => 'date',
                'grid_gap'          => 2,
                'border_radius'     => 0,

                'view_all_label'    => 'VIEW ALL',
                'overlay_color'     => '#000000',
                'overlay_opacity'   => 55,
                'overlay_text_color'=> '#ffffff',
                'count_font'        => '42px|1.05|500',
                'label_font'        => '12px|1.4|600',

                'section_id'        => '',
                'extracss'          => '',
                'css'               => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_icore_photo_grid',
                $this->vcAssetUrl('photo-grid.min.css'),
                [],
                '1.0.0'
            );

            wp_enqueue_script(
                $this->prefix . '_icore_photo_grid_js',
                $this->vcAssetUrl('photo-grid.min.js'),
                ['jquery'],
                '1.0.0',
                true
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-photo-grid';
        }

        /**
         * {@inheritDoc}
         */
        public function initializeShortcode(): void
        {
            if ( ! defined('WPB_VC_VERSION') ) {
                return;
            }

            $this->registerAutocomplete();

            $this->vcMapper([
                'name'        => __('ICore Photo Grid', 'eventsbyrsquare-core'),
                'description' => __('Featured photo grid from Photo Albums with PhotoSwipe lightbox.', 'eventsbyrsquare-core'),
                'params'      => $this->loadParam(function () {
                    $this->addDropdownParam(__('Show', 'eventsbyrsquare-core'), 'source', [
                        __('Images from all albums', 'eventsbyrsquare-core')           => 'all',
                        __('Images from selected albums', 'eventsbyrsquare-core')      => 'albums',
                        __('Images from albums in categories', 'eventsbyrsquare-core') => 'category',
                    ], 'category', [
                        'admin_label' => true,
                    ]);

                    $this->addParam('autocomplete', 'posts', [
                        'heading'     => __('Choose albums', 'eventsbyrsquare-core'),
                        'settings'    => [
                            'multiple'   => true,
                            'min_length' => 0,
                        ],
                        'save_always' => true,
                        'description' => __('Field accepts album ID or title.', 'eventsbyrsquare-core'),
                        'dependency'  => [
                            'element' => 'source',
                            'value'   => ['albums'],
                        ],
                    ]);

                    $this->addParam('autocomplete', 'category', [
                        'heading'     => __('Choose album categories', 'eventsbyrsquare-core'),
                        'settings'    => [
                            'multiple'   => true,
                            'min_length' => 0,
                        ],
                        'save_always' => true,
                        'description' => __('Field accepts album category ID, title, or slug. Leave empty to use all albums.', 'eventsbyrsquare-core'),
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

                    $this->addNumberParam(__('Grid gap', 'eventsbyrsquare-core'), 'grid_gap', 2, 0, 80, 'px', [
                        'description' => __('Gap between grid cells. Applies to all breakpoints.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addNumberParam(__('Border radius', 'eventsbyrsquare-core'), 'border_radius', 0, 0, 80, 'px');

                    $viewAllGroup = __('View All', 'eventsbyrsquare-core');

                    $this->addTextParam(__('Label', 'eventsbyrsquare-core'), 'view_all_label', 'VIEW ALL', [
                        'group' => $viewAllGroup,
                    ]);

                    $this->addColorParam(__('Overlay color', 'eventsbyrsquare-core'), 'overlay_color', '#000000', [
                        'group' => $viewAllGroup,
                    ]);

                    $this->addNumberParam(__('Overlay opacity', 'eventsbyrsquare-core'), 'overlay_opacity', 55, 0, 100, '%', [
                        'group' => $viewAllGroup,
                    ]);

                    $this->addColorParam(__('Text color', 'eventsbyrsquare-core'), 'overlay_text_color', '#ffffff', [
                        'group' => $viewAllGroup,
                    ]);

                    $this->addFontSizer(__('Count typography', 'eventsbyrsquare-core'), 'count_font', '42px|1.05|500', [
                        'group' => $viewAllGroup,
                    ]);

                    $this->addFontSizer(__('Label typography', 'eventsbyrsquare-core'), 'label_font', '12px|1.4|600', [
                        'group' => $viewAllGroup,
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
        protected function html($params, $atts, $content = null)
        {
            if ( is_array($params) && count($params) ) {
                extract($params);
            }

            $images = $this->queryAlbumImages($params);
            $total  = count($images);

            if ( $total < 1 ) {
                if ( $this->isWpbakeryEditor() ) {
                    return '<div class="icore-photo-grid icore-photo-grid--empty">' . esc_html__('No images found. Check the selected albums or categories.', 'eventsbyrsquare-core') . '</div>';
                }

                return '';
            }

            $dynamicId = "icore-photo-grid-el-{$this->helper->uniqueId()}";

            if ( ! empty($section_id) ) {
                $dynamicId = $section_id;
            }

            $preparedCss = [];

            if ( ! empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $cssClass   = $this->getShortcodeCssClass($css, $atts);
            $countFont  = $this->helper->resolveFontSizer((string) $count_font);
            $labelFont  = $this->helper->resolveFontSizer((string) $label_font);
            $showOverlay = $total > self::VISIBLE_COUNT;
            $visible     = array_slice($images, 0, self::VISIBLE_COUNT);
            $hidden      = $showOverlay ? array_slice($images, self::VISIBLE_COUNT) : [];
            $remaining   = max(0, $total - self::VISIBLE_COUNT);

            $styleProps = $this->styleProp([
                '--icore-pg-gap'             => intval($grid_gap) . 'px',
                '--icore-pg-radius'          => intval($border_radius) . 'px',
                '--icore-pg-overlay-color'   => $overlay_color,
                '--icore-pg-overlay-opacity' => max(0, min(100, intval($overlay_opacity))),
                '--icore-pg-text-color'      => $overlay_text_color,
                '--icore-pg-count-size'      => $countFont->font_size,
                '--icore-pg-count-lh'        => $countFont->line_height,
                '--icore-pg-count-weight'    => $countFont->font_weight,
                '--icore-pg-label-size'      => $labelFont->font_size,
                '--icore-pg-label-lh'        => $labelFont->line_height,
                '--icore-pg-label-weight'    => $labelFont->font_weight,
            ]);

            $wrapperClass = trim(implode(' ', array_filter([
                'icore-photo-grid',
                'dt-gallery-container',
                implode(' ', $preparedCss),
                $cssClass,
            ])));

            ob_start();
            ?>
            <div
                id="<?php echo esc_attr($dynamicId); ?>"
                class="<?php echo esc_attr($wrapperClass); ?>"
                style="<?php echo esc_attr($styleProps); ?>"
            >
                <div class="icore-photo-grid__grid">
                    <?php foreach ( $visible as $index => $image ) : ?>
                        <?php
                        $isFeatured = (0 === $index);
                        $isLast     = ((self::VISIBLE_COUNT - 1) === $index);
                        $withOverlay = $showOverlay && $isLast;
                        $itemClass  = 'icore-photo-grid__item';

                        if ( $isFeatured ) {
                            $itemClass .= ' icore-photo-grid__item--featured';
                        }

                        if ( $withOverlay ) {
                            $itemClass .= ' icore-photo-grid__item--view-all';
                        }
                        ?>
                        <figure class="<?php echo esc_attr($itemClass); ?>">
                            <?php echo $this->renderVisibleItem($image, $isFeatured, $withOverlay, $remaining, $view_all_label, $total); ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
                <?php if ( ! empty($hidden) ) : ?>
                    <div class="icore-photo-grid__hidden" aria-hidden="true">
                        <?php foreach ( $hidden as $image ) : ?>
                            <?php echo $this->renderHiddenItem($image); ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Query flattened album images, sorted as images.
         *
         * @param array $params
         * @return array<int, array<string, mixed>>
         */
        private function queryAlbumImages(array $params): array
        {
            $albumIds = $this->queryAlbumIds($params);

            if ( empty($albumIds) ) {
                return [];
            }

            $mediaItems = [];

            foreach ( $albumIds as $albumId ) {
                $galleryMedia = get_post_meta((int) $albumId, '_dt_album_media_items', true);

                if ( is_array($galleryMedia) ) {
                    $mediaItems = array_merge($mediaItems, $galleryMedia);
                }
            }

            $mediaItems = array_values(array_unique(array_filter(array_map('intval', $mediaItems))));

            if ( empty($mediaItems) ) {
                return [];
            }

            $orderby = in_array($params['orderby'], self::ALLOWED_ORDERBY, true) ? $params['orderby'] : 'date';
            $order   = ('asc' === strtolower((string) $params['order'])) ? 'ASC' : 'DESC';

            $query = new WP_Query([
                'post_type'      => 'attachment',
                'post_mime_type' => 'image',
                'post_status'    => 'inherit',
                'post__in'       => $mediaItems,
                'orderby'        => $orderby,
                'order'          => $order,
                'posts_per_page' => -1,
                'no_found_rows'  => true,
            ]);

            $images = [];

            if ( $query->have_posts() ) {
                foreach ( $query->posts as $attachment ) {
                    $slide = $this->buildSlideData((int) $attachment->ID);

                    if ( $slide ) {
                        $images[] = $slide;
                    }
                }
            }

            wp_reset_postdata();

            return $images;
        }

        /**
         * Resolve album IDs from the selected source mode.
         *
         * @param array $params
         * @return int[]
         */
        private function queryAlbumIds(array $params): array
        {
            $source = isset($params['source']) ? $params['source'] : 'category';

            $args = [
                'post_type'      => 'dt_gallery',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ];

            if ( 'albums' === $source ) {
                $albumIds = $this->parseIdList($params['posts'] ?? '');

                if ( empty($albumIds) ) {
                    return [];
                }

                $args['post__in'] = $albumIds;
            } elseif ( 'category' === $source ) {
                $terms = $this->parseIdList($params['category'] ?? '');

                if ( ! empty($terms) ) {
                    $field = is_numeric($terms[0]) ? 'term_id' : 'slug';
                    $args['tax_query'] = [
                        [
                            'taxonomy' => 'dt_gallery_category',
                            'field'    => $field,
                            'terms'    => $terms,
                        ],
                    ];
                }
            }

            $query = new WP_Query($args);

            return array_map('intval', $query->posts);
        }

        /**
         * @param int $attachmentId
         * @return array<string, mixed>|null
         */
        private function buildSlideData(int $attachmentId): ?array
        {
            $full = wp_get_attachment_image_src($attachmentId, 'full');

            if ( ! $full ) {
                return null;
            }

            $alt = get_post_meta($attachmentId, '_wp_attachment_image_alt', true);

            return [
                'id'     => $attachmentId,
                'url'    => $full[0],
                'width'  => (int) $full[1],
                'height' => (int) $full[2],
                'alt'    => is_string($alt) ? $alt : '',
            ];
        }

        /**
         * @param array  $image
         * @param bool   $isFeatured
         * @param bool   $withOverlay
         * @param int    $remaining
         * @param string $label
         * @param int    $total
         * @return string
         */
        private function renderVisibleItem(array $image, bool $isFeatured, bool $withOverlay, int $remaining, string $label, int $total): string
        {
            $thumbSize = $isFeatured ? 'large' : 'medium_large';
            $ariaLabel = $withOverlay
                ? sprintf(__('View all %d photos', 'eventsbyrsquare-core'), $total)
                : $image['alt'];

            ob_start();
            ?>
            <a
                href="<?php echo esc_url($image['url']); ?>"
                class="icore-photo-grid__link dt-pswp-item"
                data-large_image_width="<?php echo esc_attr((string) $image['width']); ?>"
                data-large_image_height="<?php echo esc_attr((string) $image['height']); ?>"
                <?php echo $ariaLabel !== '' ? 'aria-label="' . esc_attr($ariaLabel) . '"' : ''; ?>
            >
                <?php
                echo wp_get_attachment_image(
                    $image['id'],
                    $thumbSize,
                    false,
                    [
                        'class'    => 'icore-photo-grid__img',
                        'alt'      => $image['alt'],
                        'loading'  => $isFeatured ? 'eager' : 'lazy',
                    ]
                );
                ?>
                <?php if ( $withOverlay ) : ?>
                    <span class="icore-photo-grid__overlay">
                        <span class="icore-photo-grid__overlay-bg" aria-hidden="true"></span>
                        <span class="icore-photo-grid__overlay-content">
                            <span class="icore-photo-grid__count">+<?php echo esc_html((string) $remaining); ?></span>
                            <span class="icore-photo-grid__label"><?php echo esc_html($label); ?></span>
                        </span>
                    </span>
                <?php endif; ?>
            </a>
            <?php
            return ob_get_clean();
        }

        /**
         * @param array $image
         * @return string
         */
        private function renderHiddenItem(array $image): string
        {
            return sprintf(
                '<a href="%s" class="dt-pswp-item" data-large_image_width="%s" data-large_image_height="%s" tabindex="-1"></a>',
                esc_url($image['url']),
                esc_attr((string) $image['width']),
                esc_attr((string) $image['height'])
            );
        }

        /**
         * @param string $value
         * @return array<int, string>
         */
        private function parseIdList($value): array
        {
            if ( empty($value) ) {
                return [];
            }

            return array_values(array_filter(array_map('trim', explode(',', (string) $value))));
        }

        private function isWpbakeryEditor(): bool
        {
            if ( is_admin() ) {
                return true;
            }

            if ( function_exists('vc_is_inline') && vc_is_inline() ) {
                return true;
            }

            if ( function_exists('vc_is_page_editable') && vc_is_page_editable() ) {
                return true;
            }

            return false;
        }

        private function registerAutocomplete(): void
        {
            $this->maybeLoadThe7Autocomplete();

            $tag        = $this->shortcodeName;
            $postsLabel = 'Id: %1$s - Title: %2$s';
            $taxLabel   = 'Id: %1$s - Name: %2$s - Slug: %3$s';

            if ( class_exists('The7_VC_Posts_Autocomplete') ) {
                $postsAutocomplete = new The7_VC_Posts_Autocomplete('dt_gallery', $postsLabel);
                add_filter("vc_autocomplete_{$tag}_posts_callback", [$postsAutocomplete, 'suggester']);
                add_filter("vc_autocomplete_{$tag}_posts_render", [$postsAutocomplete, 'renderer']);
            } else {
                add_filter("vc_autocomplete_{$tag}_posts_callback", [$this, 'suggestAlbums']);
                add_filter("vc_autocomplete_{$tag}_posts_render", [$this, 'renderAlbumSuggestion']);
            }

            if ( class_exists('The7_VC_Taxonomy_Autocomplete') ) {
                $categoryAutocomplete = new The7_VC_Taxonomy_Autocomplete('dt_gallery_category', $taxLabel);
                add_filter("vc_autocomplete_{$tag}_category_callback", [$categoryAutocomplete, 'suggester']);
                add_filter("vc_autocomplete_{$tag}_category_render", [$categoryAutocomplete, 'renderer']);
            } else {
                add_filter("vc_autocomplete_{$tag}_category_callback", [$this, 'suggestCategories']);
                add_filter("vc_autocomplete_{$tag}_category_render", [$this, 'renderCategorySuggestion']);
            }
        }

        private function maybeLoadThe7Autocomplete(): void
        {
            $includes = trailingslashit(get_template_directory()) . 'inc/shortcodes/includes/';

            if ( ! class_exists('The7_VC_Posts_Autocomplete') ) {
                $file = $includes . 'class-the7-vc-posts-autocomplete.php';

                if ( file_exists($file) ) {
                    require_once $file;
                }
            }

            if ( ! class_exists('The7_VC_Taxonomy_Autocomplete') ) {
                $file = $includes . 'class-the7-vc-taxonomy-autocomplete.php';

                if ( file_exists($file) ) {
                    require_once $file;
                }
            }
        }

        /**
         * @param string $query
         * @return array<int, array<string, mixed>>
         */
        public function suggestAlbums($query): array
        {
            $args = [
                'post_type'      => 'dt_gallery',
                'post_status'    => 'publish',
                'posts_per_page' => 20,
            ];

            $query = stripslashes(trim((string) $query));

            if ( $query !== '' && is_numeric($query) && (int) $query > 0 ) {
                $args['post__in'] = [(int) $query];
            } elseif ( $query !== '' ) {
                $args['s'] = $query;
            }

            $posts  = get_posts($args);
            $result = [];

            foreach ( $posts as $post ) {
                $result[] = [
                    'value' => $post->ID,
                    'label' => sprintf('Id: %s - Title: %s', $post->ID, $post->post_title),
                ];
            }

            return $result;
        }

        /**
         * @param array $entry
         * @return array<string, mixed>|false
         */
        public function renderAlbumSuggestion($entry)
        {
            $post = get_post((int) $entry['value']);

            if ( ! $post ) {
                return false;
            }

            return [
                'value' => $post->ID,
                'label' => sprintf('Id: %s - Title: %s', $post->ID, $post->post_title),
            ];
        }

        /**
         * @param string $query
         * @return array<int, array<string, mixed>>
         */
        public function suggestCategories($query): array
        {
            $args = [
                'taxonomy'   => 'dt_gallery_category',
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
            $term  = get_term_by($field, $value, 'dt_gallery_category');

            if ( ! $term ) {
                return false;
            }

            return [
                'value' => $term->term_id,
                'label' => sprintf('Id: %s - Name: %s - Slug: %s', $term->term_id, $term->name, $term->slug),
            ];
        }
    }

    new ICorePhotoGrid();
}
