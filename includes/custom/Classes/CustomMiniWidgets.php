<?php

if ( ! defined( 'ABSPATH' ) )
	exit;

if( ! class_exists('CustomSearchMiniWidgets') ) {

    class CustomSearchMiniWidgets
    {
        /**
		 * The single instance of the class.
		 *
		 * @var CustomSearchMiniWidgets
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return CustomSearchMiniWidgets
		 */
		public static function instance()
        {
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}
			return self::$_instance;
		}

        /**
         * Create a new instance
         */
        public function __construct()
        {
            add_filter('header_layout_elements', [$this, 'registerCustomHeaderWidgets'], 10, 1);
            add_action('presscore_render_header_element-icore_search', [$this, 'renderICoreSearchWidget']);
        }

        /**
         * Register custom header mini widgets
         *
         * @param array $widgets
         * @return array
         */
        public function registerCustomHeaderWidgets(array $widgets): array
        {
            return array_merge($widgets, [
                'icore_search'   => [
                    'title' => _x( 'ICore Search', 'custom-mini-widgets', 'izzycart-core' ),
                    'class' => ''
                ],
            ]);
        }

        public function renderICoreSearchWidget()
        {
            $classes = presscore_get_mini_widget_class( 'header-elements-search',[
                'icore-mini-widgets',
                'icore-mini-search',
                'mini-search'
            ]);

            add_action('wp_footer', [$this, 'renderSearchFormTemplate'], 100);

            ob_start();
            ?>
            <div class="<?php echo implode( ' ', $classes ); ?>">
                <a href="#" class="icore-mini-search-toggle icore-mini-widgets-box-item" aria-label="<?php esc_attr_e( 'Search', 'izzycart-core' ); ?>" onclick="event.preventDefault();window.$iCore.actions.openSearchWidget(this, event)" data-temp="icore-mini-widget-search-temp">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M11 2C15.968 2 20 6.032 20 11C20 15.968 15.968 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2ZM11 18C14.8675 18 18 14.8675 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18ZM19.4853 18.0711L22.3137 20.8995L20.8995 22.3137L18.0711 19.4853L19.4853 18.0711Z"></path></svg>
                </a>
            </div>
            <?php
            echo ob_get_clean();
        }

        public function renderSearchFormTemplate()
        {
            ob_start();
            ?>
            <div id="icore-mini-widget-search-temp" class="icore-mini-widget-search-modal">
                <div class="icore-mini-widget-search-modal-content">
                    <form class="searchform icore-mini-widget-searchform" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <div class="screen-reader-text"><?php esc_html_e( 'Search:', 'izzycart-core' ); ?></div>
                        <input type="text" aria-label="<?php esc_attr_e( 'Search', 'izzycart-core' ); ?>" class="field searchform-s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_html__( 'Enter Keyword...', 'izzycart-core' ); ?>" title="<?php esc_attr_e( 'Search form', 'izzycart-core' ) ?>"/>
                        <button type="submit" class="icore-mini-widget-search-submit" aria-label="<?php esc_attr_e( 'Submit Search', 'izzycart-core' ); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M11 2C15.968 2 20 6.032 20 11C20 15.968 15.968 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2ZM11 18C14.8675 18 18 14.8675 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18ZM19.4853 18.0711L22.3137 20.8995L20.8995 22.3137L18.0711 19.4853L19.4853 18.0711Z"></path></svg>
                        </button>
                    </form>
                    <button type="button" class="icore-mini-widget-search-close" aria-label="<?php esc_attr_e( 'Close Search', 'izzycart-core' ); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            </div>
            <?php
            echo ob_get_clean();
        }
    }

    CustomSearchMiniWidgets::instance();
}