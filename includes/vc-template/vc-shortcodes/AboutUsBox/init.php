<?php

if( ! class_exists('ICoreAboutUsBox') ) {

    class ICoreAboutUsBox extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'bg_image'                  => '',
                'show_heading'              => '_yes',
                'heading_text'              => __('Our promise', 'eventsbyrsquare-core'),
                'title'                     => '',
                'min_height'                => 620,
                'border_radius'             => 20,
                'enable_link'               => '',
                'link'                      => '',
                'button_text'               => __('All About Us', 'eventsbyrsquare-core'),
                'clipper_width'             => 200,

                'founder_image'             => '',
                'founder_image_2x'          => '',
                'founder_name'              => '',
                'founder_position'          => __('Founder', 'eventsbyrsquare-core'),
                'founder_name_color'        => '#FFFFFF',
                'founder_position_color'    => '#024BA4',

                'overlay_color'             => 'rgba(0,0,0,0.8)',
                'title_color'               => '#FFFFFF',
                'content_color'             => '#FFFFFF',
                'heading_color'             => '#FFFFFF',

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
                $this->prefix . '_about_us_box',
                $this->vcAssetUrl('about-us-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-about-us-box';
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
                'name'                      => __( 'About Us Box', 'eventsbyrsquare-core' ),
                'description'               => 'Add about us box element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addImageParam(__('Background Image', 'eventsbyrsquare-core'), 'bg_image', '', [
                        'admin_label'   => false,
                        'holder'        => 'img',
                        'class'         => 'icore_attach_image',
                    ]);

                    $this->addCheckboxParam(__('Show heading', 'eventsbyrsquare-core'), 'show_heading', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '_yes');

                    $this->addTextParam(__('Heading', 'eventsbyrsquare-core'), 'heading_text', __('Our promise', 'eventsbyrsquare-core'), [
                        'dependency'    => [
                            'element'   => 'show_heading',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addTextParam(__('Title', 'eventsbyrsquare-core'), 'title', '', [
                        'holder'        => 'div',
                        'admin_label'   => false,
                        'class'         => 'icore_sc-item_heading',
                    ]);

                    $this->addWysiwygParam(__('Description', 'eventsbyrsquare-core'), '', [
                        'description' => __('Provide the description.', 'eventsbyrsquare-core'),
                        'holder'        => 'div',
                        'admin_label'   => false,
                        'class'         => 'icore_sc-item_description',
                    ]);

                    $this->addNumberParam(__('Box Min. Height', 'eventsbyrsquare-core'), 'min_height', 620, 200, 1000, 'px');

                    $this->addNumberParam(__('Box Border Radius', 'eventsbyrsquare-core'), 'border_radius', 20, 0, 100, 'px');

                    $this->addSeparator(__('Links & Button', 'eventsbyrsquare-core'));

                    $this->addCheckboxParam(__('Enable link', 'eventsbyrsquare-core'), 'enable_link', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '');

                    $this->addLinkParam(__('URL (Link)', 'eventsbyrsquare-core'), 'link', '', [
                        'dependency'    => [
                            'element'   => 'enable_link',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addTextParam(__('Button Text', 'eventsbyrsquare-core'), 'button_text', __('All About Us', 'eventsbyrsquare-core'), [
                        'dependency'    => [
                            'element'   => 'enable_link',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addSeparator(__('Clipper Settings', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Clipper width', 'eventsbyrsquare-core'), 'clipper_width', 200, 50, 1000, 'px');

                    // Founder Group Settings
                    $this->addImageParam(__('Founder Image', 'eventsbyrsquare-core'), 'founder_image', '', [
                        'group' => __('Founder', 'eventsbyrsquare-core'),
                        'admin_label'   => false,
                        'holder'        => 'img',
                        'class'         => 'icore_attach_image',
                    ]);

                    $this->addImageParam(__('Founder Image (Retina)', 'eventsbyrsquare-core'), 'founder_image_2x', '', [
                        'group' => __('Founder', 'eventsbyrsquare-core'),
                        'admin_label'   => false,
                    ]);

                    $this->addTextParam(__('Founder\'s Name', 'eventsbyrsquare-core'), 'founder_name', '', [
                        'group' => __('Founder', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'founder_image',
                            'not_empty' => true,
                        ]
                    ]);

                    $this->addTextParam(__('Founder\'s Position', 'eventsbyrsquare-core'), 'founder_position', __('Founder', 'eventsbyrsquare-core'), [
                        'group' => __('Founder', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'founder_image',
                            'not_empty' => true,
                        ]
                    ]);

                    $this->addColorParam(__('Founder Name color', 'eventsbyrsquare-core'), 'founder_name_color', '#FFFFFF', [
                        'group' => __('Founder', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'founder_image',
                            'not_empty' => true,
                        ]
                    ]);

                    $this->addColorParam(__('Founder Position color', 'eventsbyrsquare-core'), 'founder_position_color', '#024BA4', [
                        'group' => __('Founder', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'founder_image',
                            'not_empty' => true,
                        ]
                    ]);

                    // Color Group Settings
                    $this->addColorParam(__('Overlay color', 'eventsbyrsquare-core'), 'overlay_color', 'rgba(0,0,0,0.8)', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Title color', 'eventsbyrsquare-core'), 'text_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Content color', 'eventsbyrsquare-core'), 'content_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Heading color', 'eventsbyrsquare-core'), 'heading_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);


                    // Styling Group Settings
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
            if (is_array($params) && count($params)) {
                extract($params);
            }

            if ( empty($founder_image) || (empty($title) && empty($content)) ) {
                return;
            }

            $dynamicId = "icore-about-us-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $styleProps = $this->styleProp([
                '--icore-about-us-box-min-h'            => $min_height . 'px',
                '--icore-about-us-box-border-r'         => $border_radius . 'px',
                '--icore-about-us-box-overlay-color'    => $overlay_color,
                '--icore-about-us-box-title-color'      => $title_color,
                '--icore-about-us-box-desc-color'       => $content_color,
                '--icore-about-us-box-heading-color'    => $heading_color,
                '--icore-about-us-box-founder-n-color'  => $founder_name_color,
                '--icore-about-us-box-founder-p-color'  => $founder_position_color,
                '--icore-about-us-box-bg-img'           => 'url('.$this->helper->mediaUrl($bg_image).')',
            ]);

            $linkIsEnabled = $this->helper->toBoolean($enable_link);

            $founderRetinaId = $founder_image;
            if ( !empty($founder_image_2x) ) {
                $founderRetinaId = $founder_image_2x;
            }

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-about-us-box-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                <div class="icore-about-us-box__inner">
                    <div class="icore-about-us-box__left">
                        <div class="icore-about-us-box__left-top">
                            <?php echo do_shortcode('[icore-list-icon icon_size="8" icon_gap="12" title="'. $heading_text .'" border_width="0" border_radius="10" title_size="18" title_line_height="21" font_weight="400" icon_color="#ffffff" title_color="#ffffff" border_color="#ffffff" c_padding="0px|0px|0px|0px"]'); ?>
                        </div>
                        <div class="icore-about-us-box__left-bottom">
                            <h4 class="icore-about-us-box__left-bottom__title"><?php echo $title ?></h4>
                            <p class="icore-about-us-box__left-bottom__description"><?php echo shortcode_unautop($content); ?></p>
                        </div>
                    </div>
                    <div class="icore-about-us-box__right">
                        <div class="icore-about-us-box__founder-imagewrap">
                            <img
                                class="icore-about-us-box__founder-image"
                                alt="<?php esc_attr_e('Founder Image', 'eventsbyrsquare-core');?>"
                                src="<?php echo $this->helper->mediaUrl($founder_image); ?>"
                                srcset="<?php echo $this->helper->mediaUrl($founderRetinaId); ?> 2x"
                            />
                        </div>
                        <?php if( !empty($founder_name) ) : ?>
                            <div class="icore-about-us-box__founder-box">
                                <div class="icore-about-us-box__founder-box__inner">
                                    <span class="icore-about-us-box__founder__name"><?php echo $founder_name; ?></span>
                                    <span class="icore-about-us-box__founder__position"><?php echo $founder_position; ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="icore-about-us-box__card-clip">
                            <div class="icore-card-clip-box" style="--card-clip-bg-color: #f8fbff;--card-clip-bdradius:20px 0px 0px 0px;--container-widget-height:initial;--container-widget-width:<?php echo $clipper_width.'px'; ?>;--container-widget-flex-grow:0">
                                <div class="spacr" style="--spacer-size:38px;">
                                    <div class="spacr__inner"></div>
                                </div>
                                <div class="border-shape top-right"></div>
                                <div class="border-shape bottom-right"></div>
                                <div class="border-shape bottom-left"></div>
                            </div>
                        </div>

                        <?php if( $linkIsEnabled ) : ?>
                            <div class="icore-about-us-box__action-button">
                                <?php echo do_shortcode('[icore-fancy-button title="'. $button_text .'" link="'. $link .'" border_radius="20" border_width="0" text_size="14" text_line_height="16" font_weight="500" scheme_color="#024ba4" background_color="#f8fbff" background_hover_color="#ffffff" text_color="#000000" text_hover_color="#ffffff" psuedo_color="#ffffff" use_custom_svg_icon="_yes" icon="remixicons-arrow-right-line" icon_gap="5" btn_padding="0px|0px|0px|0px"]'); ?>
                            </div>
                        <?php endif;?>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreAboutUsBox();
}
