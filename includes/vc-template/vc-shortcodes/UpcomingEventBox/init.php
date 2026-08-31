<?php

if( ! class_exists('UpcomingEventBox') ) {

    class UpcomingEventBox extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'bg_image'                  => '',
                'show_heading'              => '_yes',
                'heading_text'              => __('Upcoming Conference', 'eventsbyrsquare-core'),
                'event_date'                => '2025/04/01',
                'title'                     => '',
                'location'                  => 'Kenya',
                'min_height'                => 620,
                'border_radius'             => 20,
                'enable_link'               => '',
                'link'                      => '',
                'button_text'               => __('Become A Partner/Sponsor', 'eventsbyrsquare-core'),
                'clipper_width'             => 300,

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
                $this->prefix . '_upcoming_event_box',
                $this->vcAssetUrl('upcoming-event-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-upcomining-event-box';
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
                'name'                      => __( 'Upcoming Event Box', 'eventsbyrsquare-core' ),
                'description'               => 'Add upcoming event box element to page',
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

                    $this->addTextParam(__('Heading', 'eventsbyrsquare-core'), 'heading_text', __('Upcoming Conference', 'eventsbyrsquare-core'), [
                        'dependency'    => [
                            'element'   => 'show_heading',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addTextParam(__('Event Date', 'eventsbyrsquare-core'), 'event_date', '2025/04/01', [
                        'admin_label'   => false,
                    ]);

                    $this->addTextParam(__('Title', 'eventsbyrsquare-core'), 'title', '', [
                        'holder'        => 'div',
                        'admin_label'   => false,
                        'class'         => 'icore_sc-item_heading',
                    ]);

                    $this->addTextareaParam(__('Location', 'eventsbyrsquare-core'), 'location', 'Kenya', [
                        'description' => __('Provide the location for the event.', 'eventsbyrsquare-core'),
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

                    $this->addTextParam(__('Button Text', 'eventsbyrsquare-core'), 'button_text', __('Become A Partner/Sponsor', 'eventsbyrsquare-core'), [
                        'dependency'    => [
                            'element'   => 'enable_link',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    $this->addSeparator(__('Clipper Settings', 'eventsbyrsquare-core'));

                    $this->addNumberParam(__('Clipper width', 'eventsbyrsquare-core'), 'clipper_width', 300, 50, 1000, 'px');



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

            if ( empty($title) || empty($location) ) {
                return;
            }

            $dynamicId = "icore-upcoming-event-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $styleProps = $this->styleProp([
                '--icore-upcoming-event-box-min-h'            => $min_height . 'px',
                '--icore-upcoming-event-box-border-r'         => $border_radius . 'px',
                '--icore-upcoming-event-box-overlay-color'    => $overlay_color,
                '--icore-upcoming-event-box-title-color'      => $title_color,
                '--icore-upcoming-event-box-desc-color'       => $content_color,
                '--icore-upcoming-event-box-heading-color'    => $heading_color,
                '--icore-upcoming-event-box-bg-img'           => 'url('.$this->helper->mediaUrl($bg_image).')',
            ]);

            $linkIsEnabled = $this->helper->toBoolean($enable_link);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-upcoming-event-box-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                <div class="icore-upcoming-event-box__inner">
                    <div class="icore-upcoming-event-box__left">
                        <div class="icore-upcoming-event-box__left-top">
                            <?php echo do_shortcode('[icore-list-icon icon_size="8" icon_gap="12" title="'. $heading_text .'" border_width="0" border_radius="10" title_size="18" title_line_height="21" font_weight="400" icon_color="#ffffff" title_color="#ffffff" border_color="#ffffff" c_padding="0px|0px|0px|0px" animate="_yes"]'); ?>
                        </div>
                        <div class="icore-upcoming-event-box__left-bottom">
                            <h4 class="icore-upcoming-event-box__left-bottom__title"><?php echo $title ?></h4>
                            <p class="icore-upcoming-event-box__left-bottom__location">
                                <span class="icore-upcoming-event-box__left-bottom__location__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364L12 23.7279ZM16.9497 15.9497C19.6834 13.2161 19.6834 8.78392 16.9497 6.05025C14.2161 3.31658 9.78392 3.31658 7.05025 6.05025C4.31658 8.78392 4.31658 13.2161 7.05025 15.9497L12 20.8995L16.9497 15.9497ZM12 13C10.8954 13 10 12.1046 10 11C10 9.89543 10.8954 9 12 9C13.1046 9 14 9.89543 14 11C14 12.1046 13.1046 13 12 13Z"></path></svg>
                                </span>
                                <span class="icore-upcoming-event-box__left-bottom__location__text"><?php echo esc_html($location); ?></span>
                            </p>
                            <div class="icore-upcoming-event-box__left-bottom__countdown"><?php echo do_shortcode('[ult_countdown count_style="ult-cd-s2" datetime="'. $event_date .' 00:00:00" countdown_opts="sday,shr,smin,ssec" tick_col="#ffffff" tick_sep_col="#efefef" el_class="icore-upcoming-event-box__left-bottom__countdown-el" timer_digit_font_family="font_family:Roboto|font_call:Roboto|variant:600" tick_style="font-weight:600;" timer_unit_font_family="font_family:Roboto|font_call:Roboto|variant:500" tick_unit_style="font-weight:400;" css_countdown=".vc_custom_1737805348663{margin-bottom: 0px !important;}"]'); ?></div>
                        </div>
                    </div>
                    <div class="icore-upcoming-event-box__right">

                        <div class="icore-upcoming-event-box__card-clip">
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
                            <div class="icore-upcoming-event-box__action-button">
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

    new UpcomingEventBox();
}
