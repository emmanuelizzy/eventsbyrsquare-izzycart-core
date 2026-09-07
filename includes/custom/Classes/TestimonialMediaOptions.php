<?php

if ( ! class_exists('TestimonialMediaOptions') ) {

    class TestimonialMediaOptions
    {
        public const META_TYPE = '_testimonial_type';
        public const META_MEDIA = '_testimonial_media_id';
        public const META_TRANSCRIPT = '_testimonial_transcript';
        public const META_LINK_LABEL = '_testimonial_link_label';
        public const META_WA_NAME = '_testimonial_wa_name';
        public const META_WA_MESSAGE = '_testimonial_wa_message';
        public const META_WA_REPLY = '_testimonial_wa_reply';

        public function __construct()
        {
            add_action('add_meta_boxes', [$this, 'registerMetaBox']);
            add_action('save_post_dt_testimonials', [$this, 'onSave']);
            add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);
        }

        public function registerMetaBox(): void
        {
            add_meta_box(
                'icore_testimonial_media_meta_box',
                __('Testimonial Media', 'eventsbyrsquare-core'),
                [$this, 'render'],
                'dt_testimonials',
                'normal',
                'high'
            );
        }

        public function enqueueAdminAssets(string $hook): void
        {
            global $post_type;

            if ( !in_array($hook, ['post.php', 'post-new.php'], true) || $post_type !== 'dt_testimonials' ) {
                return;
            }

            wp_enqueue_media();

            wp_enqueue_script(
                'icore-testimonial-media-admin',
                IzzycartCore()->plugin_url() . 'assets/js/testimonial-media-admin.js',
                ['jquery'],
                '1.0.1',
                true
            );

            wp_enqueue_style(
                'icore-testimonial-media-admin',
                IzzycartCore()->plugin_url() . 'assets/css/testimonial-media-admin.css',
                [],
                '1.0.0'
            );
        }

        public function render($post): void
        {
            $type = self::getType((int) $post->ID);
            $mediaId = (int) get_post_meta($post->ID, self::META_MEDIA, true);
            $transcript = (string) get_post_meta($post->ID, self::META_TRANSCRIPT, true);
            $linkLabel = (string) get_post_meta($post->ID, self::META_LINK_LABEL, true);
            $waName = (string) get_post_meta($post->ID, self::META_WA_NAME, true);
            $waMessage = (string) get_post_meta($post->ID, self::META_WA_MESSAGE, true);
            $waReply = (string) get_post_meta($post->ID, self::META_WA_REPLY, true);
            $mediaUrl = $mediaId ? wp_get_attachment_url($mediaId) : '';
            $mediaTitle = $mediaId ? get_the_title($mediaId) : '';

            wp_nonce_field('icore_testimonial_media_save', 'icore_testimonial_media_nonce');
            ?>
            <p class="icore-tm-help">
                <?php esc_html_e('The post title is the author name. The editor is the short quote shown on the left of the homepage. Use the fields below only when this testimonial has WhatsApp, audio, video, or image proof.', 'eventsbyrsquare-core'); ?>
            </p>

            <p>
                <label for="icore_testimonial_type"><strong><?php esc_html_e('Type', 'eventsbyrsquare-core'); ?></strong></label><br>
                <select name="icore_testimonial_type" id="icore_testimonial_type">
                    <option value="quote" <?php selected($type, 'quote'); ?>><?php esc_html_e('Quote', 'eventsbyrsquare-core'); ?></option>
                    <option value="whatsapp" <?php selected($type, 'whatsapp'); ?>><?php esc_html_e('WhatsApp', 'eventsbyrsquare-core'); ?></option>
                    <option value="audio" <?php selected($type, 'audio'); ?>><?php esc_html_e('Audio / voice note', 'eventsbyrsquare-core'); ?></option>
                    <option value="video" <?php selected($type, 'video'); ?>><?php esc_html_e('Video', 'eventsbyrsquare-core'); ?></option>
                    <option value="image" <?php selected($type, 'image'); ?>><?php esc_html_e('Image', 'eventsbyrsquare-core'); ?></option>
                </select>
            </p>

            <div class="icore-tm-group" data-types="audio,video,image">
                <p>
                    <label><strong><?php esc_html_e('Media file', 'eventsbyrsquare-core'); ?></strong></label><br>
                    <input type="hidden" name="icore_testimonial_media_id" id="icore_testimonial_media_id" value="<?php echo esc_attr((string) $mediaId); ?>">
                    <span class="icore-tm-media-label" id="icore_testimonial_media_label">
                        <?php echo $mediaId ? esc_html($mediaTitle . ' — ' . $mediaUrl) : esc_html__('No file selected', 'eventsbyrsquare-core'); ?>
                    </span><br>
                    <button type="button" class="button" id="icore_testimonial_media_select"><?php echo $type === 'image' ? esc_html__('Select image', 'eventsbyrsquare-core') : esc_html__('Select audio or video', 'eventsbyrsquare-core'); ?></button>
                    <button type="button" class="button" id="icore_testimonial_media_clear" <?php echo $mediaId ? '' : 'style="display:none"'; ?>><?php esc_html_e('Remove', 'eventsbyrsquare-core'); ?></button>
                </p>
            </div>

            <div class="icore-tm-group" data-types="image">
                <p>
                    <label for="icore_testimonial_link_label"><strong><?php esc_html_e('Link label', 'eventsbyrsquare-core'); ?></strong></label><br>
                    <input type="text" class="regular-text" name="icore_testimonial_link_label" id="icore_testimonial_link_label" value="<?php echo esc_attr($linkLabel); ?>" placeholder="<?php esc_attr_e('View gift note', 'eventsbyrsquare-core'); ?>">
                    <span class="description"><?php esc_html_e('Gold link under the author. Leave blank to use “View gift note”.', 'eventsbyrsquare-core'); ?></span>
                </p>
            </div>

            <div class="icore-tm-group" data-types="audio,video">
                <p>
                    <label for="icore_testimonial_transcript"><strong><?php esc_html_e('Transcript (WebVTT)', 'eventsbyrsquare-core'); ?></strong></label><br>
                    <textarea name="icore_testimonial_transcript" id="icore_testimonial_transcript" rows="16" class="large-text code"><?php echo esc_textarea($transcript); ?></textarea>
                    <span class="description"><?php esc_html_e('Paste the WEBVTT block from the ideas markdown. Timed cues highlight as the audio or video plays. Plain text still works, without highlighting.', 'eventsbyrsquare-core'); ?></span>
                </p>
            </div>

            <div class="icore-tm-group" data-types="whatsapp">
                <p>
                    <label for="icore_testimonial_wa_name"><strong><?php esc_html_e('WhatsApp display name', 'eventsbyrsquare-core'); ?></strong></label><br>
                    <input type="text" class="regular-text" name="icore_testimonial_wa_name" id="icore_testimonial_wa_name" value="<?php echo esc_attr($waName); ?>" placeholder="<?php esc_attr_e('Amina B.', 'eventsbyrsquare-core'); ?>">
                    <span class="description"><?php esc_html_e('First name or business name only. Never a phone number.', 'eventsbyrsquare-core'); ?></span>
                </p>
                <p>
                    <label for="icore_testimonial_wa_message"><strong><?php esc_html_e('WhatsApp message', 'eventsbyrsquare-core'); ?></strong></label><br>
                    <textarea name="icore_testimonial_wa_message" id="icore_testimonial_wa_message" rows="8" class="large-text"><?php echo esc_textarea($waMessage); ?></textarea>
                </p>
                <p>
                    <label for="icore_testimonial_wa_reply"><strong><?php esc_html_e('Optional reply', 'eventsbyrsquare-core'); ?></strong></label><br>
                    <textarea name="icore_testimonial_wa_reply" id="icore_testimonial_wa_reply" rows="3" class="large-text"><?php echo esc_textarea($waReply); ?></textarea>
                </p>
            </div>
            <?php
        }

        public function onSave(int $postId): void
        {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
                return;
            }

            if ( !isset($_POST['icore_testimonial_media_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['icore_testimonial_media_nonce'])), 'icore_testimonial_media_save') ) {
                return;
            }

            if ( !current_user_can('edit_post', $postId) ) {
                return;
            }

            $type = isset($_POST['icore_testimonial_type']) ? sanitize_key(wp_unslash($_POST['icore_testimonial_type'])) : 'quote';
            if ( !in_array($type, ['quote', 'whatsapp', 'audio', 'video', 'image'], true) ) {
                $type = 'quote';
            }

            update_post_meta($postId, self::META_TYPE, $type);
            update_post_meta($postId, self::META_MEDIA, isset($_POST['icore_testimonial_media_id']) ? absint($_POST['icore_testimonial_media_id']) : 0);
            update_post_meta($postId, self::META_TRANSCRIPT, isset($_POST['icore_testimonial_transcript']) ? self::sanitizeTranscript(wp_unslash($_POST['icore_testimonial_transcript'])) : '');
            update_post_meta($postId, self::META_LINK_LABEL, isset($_POST['icore_testimonial_link_label']) ? sanitize_text_field(wp_unslash($_POST['icore_testimonial_link_label'])) : '');
            update_post_meta($postId, self::META_WA_NAME, isset($_POST['icore_testimonial_wa_name']) ? sanitize_text_field(wp_unslash($_POST['icore_testimonial_wa_name'])) : '');
            update_post_meta($postId, self::META_WA_MESSAGE, isset($_POST['icore_testimonial_wa_message']) ? sanitize_textarea_field(wp_unslash($_POST['icore_testimonial_wa_message'])) : '');
            update_post_meta($postId, self::META_WA_REPLY, isset($_POST['icore_testimonial_wa_reply']) ? sanitize_textarea_field(wp_unslash($_POST['icore_testimonial_wa_reply'])) : '');
        }

        public static function getType(int $postId): string
        {
            $type = (string) get_post_meta($postId, self::META_TYPE, true);

            return in_array($type, ['quote', 'whatsapp', 'audio', 'video', 'image'], true) ? $type : 'quote';
        }

        public static function sanitizeTranscript($value): string
        {
            $text = wp_check_invalid_utf8((string) $value);
            $text = wp_strip_all_tags($text);

            return $text;
        }
    }

    new TestimonialMediaOptions();
}
