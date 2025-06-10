<?php

if ( ! defined( 'ABSPATH' ) )
	exit;

if( ! class_exists('OverrideThemeAndWordpressCore') ) {

    class OverrideThemeAndWordpressCore  {

        /**
		 * The single instance of the class.
		 *
		 * @var OverrideThemeAndWordpressCore
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return OverrideThemeAndWordpressCore
		 */
		public static function instance()
        {
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}
			return self::$_instance;
		}

        public function __construct()
        {
            add_action( 'admin_init', array($this, 'add_read_post_capability_to_admins') );

            remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
            remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );

            // Allow HTML descriptions in WordPress Menu
            remove_filter( 'nav_menu_description', 'strip_tags' );

            // Render
            add_filter( 'wp_setup_nav_menu_item', array($this, 'my_plugin_wp_setup_nav_menu_item') );

            // add_filter('presscore_nav_menu_args', array($this, 'updateWalkerNavArgumentsForMenu'), 10, 1);

            add_filter( 'vc_iconpicker-type-the7_icons', array($this, 'populate_sendmunk_icons_list_in_vc_ui'), 99992 );

            $this->allowShortcodeInTitleAndWidgetTitle();

            add_filter( 'vc_add_element_categories', array($this, 'rearrange_element_categories'), 10, 1 );

            add_filter( 'presscore_nav_menu_args', [ $this, 'nav_menu_args_filter' ], 15, 1 );

            add_action('presscore_render_header_element-button', array($this, 'update_header_button_markup'), 12, 1);

            add_action('wp_footer', array($this, 'addTemplatesToFooter'), 200);
        }

        public function addTemplatesToFooter(): void
        {
            ob_start();
            ?>

            <template id="x-hoh-team-details-template">
                <div class="hoh-team-details-sidedrawer" data-style="bio-fullscreen-alt" style="--hoh-cursor-close:url('<?php echo IzzycartCore()->plugin_url() . 'images/cursor-close.svg'; ?>')">
                    <div class="inner-wrap">
                        <div class="hoh-team-details-sidedrawer__team_member_details">
                            <div class="bio-inner">
                                <span class="hoh-mobile-close"></span>
                                <h2 class="hoh-team-details__name">{%TEAM_TITLE%}</h2>
                                <div class="hoh-team-details__team-desc">{%TEAM_CONTENT%}</div>
                            </div>
                        </div>
                        <div class="hoh-team-details-sidedrawer__team_member_picture">
                            <div class="team_member_image_bg_cover"></div>
                            <div class="hoh-team-details-sidedrawer__team_member_picture_wrap">
                                <div class="team_member_image" style="background-image: url({%TEAM_FEATURED_IMAGE%}); opacity: 1;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <?php
            echo ob_get_clean();
        }

        function add_read_post_capability_to_admins() {
            // Get the administrator role
            $role = get_role( 'administrator' );
            // Check if role exists and add the capability
            if ( $role ) {
                $role->add_cap( 'read_post' );
                $role->add_cap( 'read_tablepress_table' );
            }
        }


        function override_custom_map_meta_cap( $caps, $cap, $user_id, $args )
        {
            $meta_caps = array(
                'read_post'        => 'manage_options',
            );

            $meta_caps = apply_filters( 'hillstar_map_meta_cap', $meta_caps );

            $caps = array_diff( $caps, array_keys( $meta_caps ) );

            if ( isset( $meta_caps[$cap] ) ) {
                $caps[] = $meta_caps[$cap];
            }

            return $caps;
        }

        public function update_header_button_markup()
        {

        }

        public function nav_menu_args_filter( $args = array() )
        {
            $registered_menus = wp_get_nav_menus();
            $registered_menus = current( array_filter($registered_menus, function($menu) {
                return $menu->slug === 'orphan-menu';
            }) );

            return $args;
        }

        /**
         * Rearrange Visual Composer Modal Tabs
         *
         * @param array $tabs
         * @return array
         */
        public function rearrange_element_categories( $tabs )
        {
            if (count($tabs) > 10) {
                $tabs = repositionArrayElement($tabs, 10, 7);
            }
            return $tabs;
        }

        /**
		 * Add the7 fonts in shortcodes VC UI.
		 *
		 * @param array $icons_classes
		 *
		 * @return array
		 */
		public function populate_sendmunk_icons_list_in_vc_ui( $icons_classes = array() )
        {
			$custom_icons = The7_Icon_Manager::get_icon_fonts_list();
			foreach ( $custom_icons as $font => $icons ) {
				$icons_classes[ $font ] = array();
				$class_prefix           = '';
				if ( $font === 'Defaults' ) {
					$class_prefix = "{$font}-";
				}

                // Check for Added Material icons
				if ( $font === 'materialicons' ) {
					$class_prefix = "{$font}-";
				}

                // Check for Added Material icons
				if ( $font === 'remixicons' ) {
					$class_prefix = "{$font}-";
				}

                // Check for Added Material icons
				if ( $font === 'hohwigicons' ) {
					$class_prefix = "{$font}-";
				}


				foreach ( $icons as $key => $icon ) {
					$icons_classes[ $font ][] = array( $class_prefix . $icon['class'] => $icon['class'] );
				}
			}

			return $icons_classes;
		}

        public function updateWalkerNavArgumentsForMenu($args)
        {
            $args['walker'] = new ICoreMenuWalker();
            return $args;
        }

        /**
         * Allow Shortcode Rendering in Page/Post/Widget Title
         *
         * @return void
         */
        public function allowShortcodeInTitleAndWidgetTitle() : void
        {
            add_filter('the_title', 'do_shortcode');
            add_filter('widget_title', 'do_shortcode');
        }

        public function my_plugin_wp_setup_nav_menu_item( $post )
        {
            if ( isset( $post->post_type ) ) {
                if ( 'nav_menu_item' == $post->post_type ) {
                    $post->description = apply_filters( 'nav_menu_description', $post->post_content );
                }
            }

            return $post;
        }
    }

}