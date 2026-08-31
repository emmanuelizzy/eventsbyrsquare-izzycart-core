<?php

if( ! class_exists('ICoreInfoBox') ) {

    class ICoreInfoBox extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'icon_type'                 => 'icon',
                'icon'                      => 'remixicons-apps-line',
                'icon_size'                 => 32,
                'icon_image'                => '',
                'icon_image_width'          => 48,
                'title'                     => '',
                'alignment'                 => 'left',
                'min_height'                => 490,
                'c_padding'                 => 'clamp(25px, 2.8vmax, 50px)',
                'enable_link'               => '',
                'link'                      => '',
                'button_text'               => 'Learn More',

                'icon_color'                => '#FFFFFF',
                'background_color'          => 'transparent',
                'background_hover_color'    => '#FFFFFF',
                'border_color'              => '#DFDEE5',
                'title_color'               => '#000000',
                'content_color'             => '#000000',
                'border_hover_color'        => '#FFFFFF',

                'section_id'                => '',
                'extracss'                  => '',
            ];
        }

        /**
         * {@inheritDoc}
         */
        public function registerShortcodeAssets(): void
        {
            wp_enqueue_style(
                $this->prefix . '_info_box',
                $this->vcAssetUrl('info-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-info-box';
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
                'name'                      => __( 'Info Box', 'eventsbyrsquare-core' ),
                'description'               => 'Add info box element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addDropdownParam(__('Icon Style', 'eventsbyrsquare-core'), 'icon_type', [
                        __('Font Icon Manager', 'eventsbyrsquare-core')    => 'icon',
                        __('Custom Image Icon', 'eventsbyrsquare-core')    => 'image',
                    ], 'icon');

                    $this->addIconManagerParam(__('Select Icon', 'eventsbyrsquare-core'), 'icon', 'remixicons-apps-line', [
                        'description'   => sprintf(__('Click and select icon of your choice. If you can\'t find the one that suits for your purpose, %syou can add new here.%s', 'eventsbyrsquare-core'), '<a href="'. admin_url('admin.php?page=bsf-font-icon-manager'). '">', '</a>'),
                        'dependency'    => [
                            'element'   => 'icon_type',
                            'value'     => ['icon'],
                        ]
                    ]);

                    $this->addImageParam(__('Upload Image Icon', 'eventsbyrsquare-core'), 'icon_image', '', [
                        'admin_label'   => false,
                        'holder'        => 'img',
                        'class'         => 'icore_attach_image',
                        'dependency'    => [
                            'element'   => 'icon_type',
                            'value'     => ['image'],
                        ]
                    ]);

                    $this->addNumberParam(__('Icon Size', 'eventsbyrsquare-core'), 'icon_size', 32, 8, 512, 'px', [
                        'dependency'    => [
                            'element'   => 'icon_type',
                            'value'     => ['icon'],
                        ]
                    ]);

                    $this->addNumberParam(__('Image Width', 'eventsbyrsquare-core'), 'icon_image_width', 48, 16, 512, 'px', [
                        'dependency'    => [
                            'element'   => 'icon_type',
                            'value'     => ['image'],
                        ]
                    ]);

                    $this->addTextParam(__('Title', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addWysiwygParam(__('Description', 'eventsbyrsquare-core'), '', [
                        'description' => __('Provide the description for this icon box.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addAlignmentParam(__('Alignment', 'eventsbyrsquare-core'), 'alignment', 'left');

                    $this->addNumberParam(__('Box Min. Height', 'eventsbyrsquare-core'), 'min_height', 480, 150, 1000, 'px');

                    $this->addTextParam(__('Box padding', 'eventsbyrsquare-core'), 'c_padding', 'clamp(25px, 3.5vmax, 50px)');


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

                    $this->addTextParam(__('Button Text', 'eventsbyrsquare-core'), 'button_text', __('Learn More', 'eventsbyrsquare-core'), [
                        'dependency'    => [
                            'element'   => 'enable_link',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    // Color Group Settings
                    $this->addColorParam(__('Icon color', 'eventsbyrsquare-core'), 'icon_color', '#FFFFFF', [
                        'group' => __('Color', 'eventsbyrsquare-core'),
                        'dependency'    => [
                            'element'   => 'icon_type',
                            'value'     => ['icon'],
                        ]
                    ]);

                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', 'transparent', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Background color (Hover)', 'eventsbyrsquare-core'), 'background_hover_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color', 'eventsbyrsquare-core'), 'border_color', '#DFDEE5', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Border color (Hover)', 'eventsbyrsquare-core'), 'border_hover_color', '#FFFFFF', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Title color', 'eventsbyrsquare-core'), 'text_color', '#000000', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Content color', 'eventsbyrsquare-core'), 'content_color', '#000000', ['group' => __('Color', 'eventsbyrsquare-core')]);


                    // Styling Group Settings
                    $this->addSectionIdParam();
                    $this->addExtraCssParam();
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

            $dynamicId = "icore-info-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'icore-info-box-align--' . $alignment;

            if ( !empty($smooth_scroll) && str_starts_with($link, '#')  ) {
                $preparedCss[] = 'has-link';
            }

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $styleProps = $this->styleProp([
                '--icore-info-box-min-h'            => $min_height . 'px',
                '--icore-info-box-icon-size'        => $icon_size . 'px',
                '--icore-info-box-bg-color'         => $background_color,
                '--icore-info-box-bg-hvr-color'     => $background_hover_color,
                '--icore-info-box-bdr-color'        => $border_color,
                '--icore-info-box-bdr-hvr-color'    => $border_hover_color,
                '--icore-info-box-text-color'       => $title_color,
                '--icore-info-box-desc-color'       => $content_color,
                '--icore-info-box-padding'          => $c_padding,
                '--icore-info-box-icon-color'       => $icon_color,
            ]);

            $linkIsEnabled = $this->helper->toBoolean($enable_link);

            $_link = '#';
            $linkTarget = '_self';

            if ($linkIsEnabled) {
                $logoLink = vc_build_link($link);
                $_link = $logoLink['url'];
                $linkTarget = $logoLink['target'];
            }

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-info-box-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                <div class="icore-info-box__inner">
                    <div class="icore-info-box__iconwrap icore-info-box-icon-type--<?php echo $icon_type ?>">
                        <?php if( strtolower($icon_type) === 'icon' ) : ?>
                            <span class="icore-info-box__icon">
                                <i class="<?php echo $icon ?> icore-info-box__iconwrap__icon"></i>
                            </span>
                        <?php else :
                            $imageIcon = wp_get_attachment_image_src($icon_image, 'full')[0];
                        ?>
                            <img src="<?php echo $imageIcon ?>" alt="<?php echo $title ?> icon" srcset="<?php echo $imageIcon ?> 2x" class="icore-info-box__iconwrap__image" />
                        <?php endif; ?>
                    </div>
                    <div class="icore-info-box__details">
                        <div class="icore-info-box__title">
                            <?php if( !$linkIsEnabled ) : ?>
                                <span class="icore-info-box__title-span"><?php echo $title ?></span>
                            <?php else : ?>
                                <a href="<?php echo $_link ?>" target="<?php echo $linkTarget; ?>" class="icore-info-box__title__link">
                                    <span class="icore-info-box__title-span"><?php echo $title ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="icore-info-box__desc"><?php echo shortcode_unautop($content); ?></div>
                        <?php if( $linkIsEnabled ) : ?>
                            <div class="icore-info-box__footer">
                                <div class="icore-info-box__more-link"><?php echo do_shortcode('[icore-fancy-button title="'.$button_text.'" link="'.$link.'" border_radius="20" border_width="0" text_size="14" text_line_height="16" font_weight="500" scheme_color="#024ba4" background_color="" background_hover_color="" text_color="#000000" text_hover_color="#ffffff" border_color="" border_hover_color="" psuedo_color="#f4f9ff" use_custom_svg_icon="_yes" icon="remixicons-arrow-right-line" icon_position="left" icon_gap="5" btn_padding="0px|0px|0px|0px"]'); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ICoreInfoBox();
}
