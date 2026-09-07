<?php
/**
*   @package Izzycart Function Code
*/

/*
Plugin Name: Events By Rsquare Core
Description: This is a custom Events By Rsquare functions plugin. This plugin contains custom post types, elements for WPBakery Page Builder, and other advanced features.
Author: Izzycart
Author URI: https://fiverr.com/izzycart
Version: 1.0.4
License: GPLv2 or later
Text Domain: eventsbyrsquare-core
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Autoload VarDumper
require_once __DIR__ . '/lib/var-dumper/autoload.php';

if ( ! class_exists( 'IzzycartCore' ) ) {

	final class IzzycartCore {

        private $version = '1.0.4';

        private $pluginName = 'EventsByRsquare';

        /**
         * Holds Enqueue Instance
         *
         * @var EnqueueScripts
         */
        private $enqueueInstance;

        /**
         * Store JSON Path
         *
         * @var string
         */
        public $jsonPath;

		/**
		 * The single instance of the class.
		 *
		 * @var IzzycartCore
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return IzzycartCore
		 */
		public static function instance() {
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}
			return self::$_instance;
		}

		/**
		 * constructor.
		 */
		public function __construct()
        {
			$this->load_dependencies();
			$this->init_hooks();

            $this->jsonPath = $this->plugin_path() . 'json';
		}

		public function after_setup_theme_action()
        {
			if ( ! defined( 'THE7_VERSION' ) ) {
				return;
			}

			$plugin_path = $this->plugin_path();
            require_once $plugin_path . 'includes/custom/your-custom-code.php';
            require_once $plugin_path . 'includes/vc-template/vc-template-core.php';
		}

		/**
		 * Load plugin dependencies.
		 *
		 * @since 1.0.0
		 */
		private function load_dependencies() {
            if ( ! defined( 'MY_PLUGIN_PATH' ) ) {
                define( 'MY_PLUGIN_PATH', $this->plugin_path() );
            }

            if ( ! defined( 'MY_PLUGIN_URL' ) ) {
                define( 'MY_PLUGIN_URL', $this->plugin_url() );
            }

			$plugin_path = $this->plugin_path();

			require_once $plugin_path . 'includes/functions.php';
            require_once $plugin_path . 'includes/core/DashboardWidgets.php';
			require_once $plugin_path . 'includes/ajax.php';
			require_once $plugin_path . 'includes/modules/login/core.php';

            $this->enqueueScripts();
		}

		/**
		 * Define admin hooks.
		 *
		 * @since 1.0.0
		 */
		private function init_hooks() {
			// Do it after setup theme because some strings used before init hook.
            add_action( 'init', array( $this, 'onInitializationHook' ), 10 );
            add_action( 'plugins_loaded', array( $this, 'onPluginsLoadedHook' ) );
            add_action( 'after_setup_theme', array( $this, 'after_setup_theme_action' ), 5 );
			add_filter( 'body_class', array( $this, 'plugin_version_in_body_class' ) );
		}

        /**
         * Enqueue Scripts
         *
         * @return void
         */
        public function enqueueScripts()
        {
            $plugin_path = $this->plugin_path();
            require_once $plugin_path . 'includes/core/EnqueueScripts.php';
            $this->enqueueInstance = EnqueueScripts::instance();
        }

        public function onInitializationHook()
        {
            $this->load_plugin_textdomain();
        }

        public function onPluginsLoadedHook()
        {
            add_action('init', function() {
                $plugin_path = plugin_dir_path( __FILE__ );
                require_once $plugin_path . 'includes/core/ReduxFrameworkSettings.php';
                ReduxFrameworkSettings::make()->register();
            }, 5);
        }

		/**
		 * Output plugin version as the body class.
		 *
		 * @param array $class
		 *
		 * @return array
		 */
		public function plugin_version_in_body_class( $classes ) {
			$classes[] = "eventsbyrsquare-core-v{$this->version}";

			return $classes;
		}

		/**
		 * Load plugin text domain.
		 *
		 * @since 1.1.1
		 */
		public function load_plugin_textdomain() {
			load_plugin_textdomain( 'eventsbyrsquare-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
		}

		/**
		 * Returns plugin url. With trailing slash.
		 *
		 * @return string
		 */
		public function plugin_url() {
			return plugins_url( '/', __FILE__ );
		}

		/**
		 * Returns plugin path. With trailing slash.
		 *
		 * @return string
		 */
		public function plugin_path() {
			return plugin_dir_path( __FILE__ );
		}

		/**
		 * Returns plugin base name.
		 *
		 * @return string
		 */
		public function plugin_basename() {
			return plugin_basename( __FILE__ );
		}

		/**
		 * Returns plugin version.
		 *
		 * @return string
		 */
		public function version() {
			return $this->version;
		}

		/**
		 * Returns plugin name.
		 *
		 * @return string
		 */
		public function pluginName() {
			return $this->pluginName;
		}

		/**
		 * Dynamically load minified version of script/style.
         * Returns '.min' if FALSE and empty if true
		 *
		 * @return string
		 */
		public function minifyScriptOrNot() {
			return $this->enqueueInstance->wpDebugVal() ? '' : '.min';
		}

        /**
         * Get the site logo URL
         *
         * @return string
         */
        public function siteLogoUrl(): string
        {
            $config = ICoreConfig();
            $url = $config->email_logo['url'] ?? '';

            return $url;
        }

        /**
         * Get the script enqueue prefix
         * @return string
         */
        public function enqueuePrefix() : string
        {
            return $this->enqueueInstance->prefix;
        }

        /**
         * Get An Array from JSON file
         *
         * @param string $fileName
         * @param string $dir
         * @return array|null
         */
        public function getArrayFromJsonFile($fileName, $dir = null) : ?array
        {
            $fileName = str_replace('.json', '', $fileName);
            $jsonFile = "{$this->jsonPath}/{$fileName}.json";

            if ($dir) {
                $jsonFile = "{$this->jsonPath}/{$dir}/{$fileName}.json";
            }

            if ( ! is_file($jsonFile) ) {
                return null;
            }

            $content = @file_get_contents($jsonFile);

            return json_decode($content, true);
        }


        public function iamthatiam() : bool
        {
            return false;
        }

	}

}

/**
 * Izzycart Core Instance
 *
 * @return IzzycartCore
 */
function IzzycartCore() {
	return IzzycartCore::instance();
}

IzzycartCore();


$plugin_path = plugin_dir_path( __FILE__ );
$reduxframeworkPath = $plugin_path . 'lib/redux-core/framework.php';
$frameworkExist = file_exists($reduxframeworkPath);

if ( !class_exists( 'ReduxFramework' ) && $frameworkExist ) {
    require_once $reduxframeworkPath;
}