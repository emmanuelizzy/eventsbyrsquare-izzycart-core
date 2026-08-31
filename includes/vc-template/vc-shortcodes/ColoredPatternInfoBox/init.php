<?php

if( ! class_exists('ColoredPatternInfoBox') ) {

    class ColoredPatternInfoBox extends ICoreWPBakeryShortcode
    {
        /**
         * {@inheritDoc}
         */
        public function setUpAtts(): array
        {
            return [
                'info_box_style'            => 'one',
                'icon_image'                => '',
                'icon_image_width'          => 48,
                'pre_text'                  => 'Get Early Access',
                'title'                     => '',
                'alignment'                 => 'left',
                'enable_link'               => '',
                'link'                      => '',
                'button_text'               => 'Notify me',
                'smooth_scroll'             => '',

                'pattern_image'             => '',

                'background_color'          => '#EEF5FC',
                'pre_text_color'            => '#505050',
                'title_color'               => '#201C1C',
                'content_color'             => '#505050',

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
                $this->prefix . 'colored_pattern_info_box',
                $this->vcAssetUrl('colored-pattern-info-box.min.css'),
                [],
                '1.0.0'
            );
        }

        /**
         * {@inheritDoc}
         */
        public function setShortcodeName(): string
        {
            return 'icore-colored-pattern-info-box';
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
                'name'                      => __( 'Colored pattern Info Box', 'eventsbyrsquare-core' ),
                'description'               => 'Add colored pattern info box element to page',
                'params'                    => $this->loadParam(function() {
                    // General Group Settings
                    $this->addDropdownParam(__('Style', 'eventsbyrsquare-core'), 'info_box_style', [
                        __('Vertical Style', 'eventsbyrsquare-core')      => 'one',
                        __('Horizontal Style', 'eventsbyrsquare-core')    => 'two',
                    ], 'one');

                    $this->addImageParam(__('Upload Image Icon', 'eventsbyrsquare-core'), 'icon_image', '', [
                        'admin_label'   => false,
                        'holder'        => 'img',
                        'class'         => 'icore_attach_image',
                    ]);

                    $this->addNumberParam(__('Image Width', 'eventsbyrsquare-core'), 'icon_image_width', 48, 16, 512, 'px', []);

                    $this->addTextParam(__('Pre-Text', 'eventsbyrsquare-core'), 'pre_text', 'Get Early Access', ['admin_label' => false]);

                    $this->addTextParam(__('Title', 'eventsbyrsquare-core'), 'title', '', ['admin_label' => true]);

                    $this->addWysiwygParam(__('Description', 'eventsbyrsquare-core'), '', [
                        'description' => __('Provide the description for this icon box.', 'eventsbyrsquare-core'),
                    ]);

                    $this->addAlignmentParam(__('Alignment', 'eventsbyrsquare-core'), 'alignment', 'left');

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

                    $this->addCheckboxParam(__('Smooth Scroll?', 'eventsbyrsquare-core'), 'smooth_scroll', [
                        __('Yes', 'eventsbyrsquare-core') => '_yes',
                    ], '', [
                        'dependency'    => [
                            'element'   => 'enable_link',
                            'value'     => ['_yes'],
                        ]
                    ]);

                    // Pattern Group Settings
                    $this->addImageParam(__('Upload Pattern Image', 'eventsbyrsquare-core'), 'pattern_image', '', [
                        'class' => 'icore_attach_image',
                        'group' => __('Pattern', 'eventsbyrsquare-core'),
                    ]);

                    // Color Group Settings
                    $this->addColorParam(__('Background color', 'eventsbyrsquare-core'), 'background_color', '#EEF5FC', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Pre-Text color', 'eventsbyrsquare-core'), 'pre_text_color', '#505050', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Title color', 'eventsbyrsquare-core'), 'text_color', '#201C1C', ['group' => __('Color', 'eventsbyrsquare-core')]);

                    $this->addColorParam(__('Content color', 'eventsbyrsquare-core'), 'content_color', '#505050', ['group' => __('Color', 'eventsbyrsquare-core')]);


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

            $dynamicId = "icore-colored-pattern-info-box-el-{$this->helper->uniqueId()}";

            $preparedCss = [];

            $preparedCss[] = 'icore-info-box-align--' . $alignment;

            $linkIsEnabled = $this->helper->toBoolean($enable_link);

            $_link = '#';
            $linkTarget = '_self';
            $smoothScrollEnabled = false;

            if ($linkIsEnabled) {
                $logoLink = vc_build_link($link);
                $_link = $logoLink['url'];
                $linkTarget = $logoLink['target'];
            }

            if ( $this->helper->toBoolean($smooth_scroll) && str_starts_with($_link, '#')  ) {
                $smoothScrollEnabled = true;
                $preparedCss[] = 'has-link';
            }

            $infoBoxStyle =  $info_box_style;

            $preparedCss[] = 'icore-info-box-style--'. $info_box_style;

            if ( !empty($extracss) ) {
                $preparedCss[] = $extracss;
            }

            $preparedCss = implode(" ", $preparedCss);

            if ($section_id) {
                $dynamicId = $section_id;
            }

            $styleProps = $this->styleProp([
                '--icore-info-box-bg-color'         => $background_color,
                '--icore-info-box-pretext-color'    => $pre_text_color,
                '--icore-info-box-text-color'       => $title_color,
                '--icore-info-box-desc-color'       => $content_color,
            ]);

            ob_start();
            ?>
            <div id="<?php echo $dynamicId; ?>" class="icore-colored-pattern-info-box-container<?php echo (!empty($preparedCss)) ? ' '.$preparedCss : ''; ?>" style="<?php echo $styleProps; ?>">
                <?php if( $infoBoxStyle === 'one' ) : ?>
                    <div class="icore-colored-pattern-info-box__inner">
                        <?php echo $this->styleOneHtml($params, $_link, $linkTarget, $smoothScrollEnabled, $content); ?>
                    </div>
                <?php elseif( $infoBoxStyle === 'two' ) : ?>
                    <div class="icore-colored-pattern-info-box__inner">
                        <?php echo $this->styleTwoHtml($params, $_link, $linkTarget, $smoothScrollEnabled, $content); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        public function styleOneHtml(
            array $params,
            string $_link,
            string $linkTarget,
            bool $smoothScrollEnabled,
            $content = null
        ) {

            if (is_array($params) && count($params)) {
                extract($params);
            }

            $linkIsEnabled = $this->helper->toBoolean($enable_link);

            ob_start();
            ?>
            <div class="icore-colored-pattern-info-box__pattern">
                <?php echo wp_get_attachment_image($pattern_image, 'full', false, [
                    'class' => 'icore-colored-pattern-info-box__pattern-img attachment-full',
                ]) ?>
            </div>
            <div class="icore-colored-pattern-info-box__content">
                <div class="icore-colored-pattern-info-box__iconwrap">
                    <?php echo wp_get_attachment_image($icon_image, 'full', false, [
                        'class' => 'icore-colored-pattern-info-box__iconwrap__image attachment-full',
                    ]) ?>
                </div>
                <div class="icore-colored-pattern-info-box__title">
                    <span class="icore-colored-pattern-info-box__pre-text"><?php echo $pre_text ?></span>
                    <h3 class="icore-colored-pattern-info-box__title-text"><?php echo $title ?></h3>
                </div>
                <div class="icore-colored-pattern-info-box__desc"><?php echo shortcode_unautop($content); ?></div>
                <?php if( $linkIsEnabled ) : ?>
                    <div class="icore-colored-pattern-info-box__footer">
                        <a
                            class="icore-colored-pattern-info-box__more-link<?php echo $smoothScrollEnabled ? ' anchor-link' : '' ?>"
                            href="<?php echo $_link; ?>"
                            target="<?php echo $linkTarget; ?>"
                        >
                            <span class="icore-colored-pattern-info-box__more-link__text"><?php echo $button_text ?></span>
                            <span class="icore-colored-pattern-info-box__more-link__icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="#091D58" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        public function styleTwoHtml(
            array $params,
            string $_link,
            string $linkTarget,
            bool $smoothScrollEnabled,
            $content = null
        ) {

            if (is_array($params) && count($params)) {
                extract($params);
            }

            $linkIsEnabled = $this->helper->toBoolean($enable_link);

            ob_start();
            ?>
            <div class="icore-colored-pattern-info-box__content">
                <div class="icore-colored-pattern-info-box__content-inner">
                    <div class="icore-colored-pattern-info-box__title">
                        <span class="icore-colored-pattern-info-box__pre-text"><?php echo $pre_text ?></span>
                        <h3 class="icore-colored-pattern-info-box__title-text"><?php echo $title ?></h3>
                    </div>
                    <div class="icore-colored-pattern-info-box__desc"><?php echo shortcode_unautop($content); ?></div>
                    <?php if( $linkIsEnabled ) : ?>
                        <div class="icore-colored-pattern-info-box__footer">
                            <a
                                class="icore-colored-pattern-info-box__more-link<?php echo $smoothScrollEnabled ? ' anchor-link' : '' ?>"
                                href="<?php echo $_link; ?>"
                                target="<?php echo $linkTarget; ?>"
                            >
                                <span class="icore-colored-pattern-info-box__more-link__text"><?php echo $button_text ?></span>
                                <span class="icore-colored-pattern-info-box__more-link__icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="#091D58" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="icore-colored-pattern-info-box__imageable">
                <div class="icore-colored-pattern-info-box__pattern">
                    <?php echo wp_get_attachment_image($pattern_image, 'full', false, [
                        'class' => 'icore-colored-pattern-info-box__pattern-img attachment-full',
                    ]) ?>
                </div>
                <div class="icore-colored-pattern-info-box__iconwrap">
                    <?php echo wp_get_attachment_image($icon_image, 'full', false, [
                        'class' => 'icore-colored-pattern-info-box__iconwrap__image attachment-full',
                    ]) ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    new ColoredPatternInfoBox();
}
