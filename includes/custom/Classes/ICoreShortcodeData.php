<?php

if( ! class_exists('ICoreShortcodeData') ) {

    class ICoreShortcodeData
    {
        public static $currentParam = [];
        /**
		 * The single instance of the class.
		 *
		 * @var ICoreShortcodeData
		 */
		private static $_instance = null;

		/**
		 * Main plugin instance.
		 *
		 * @return ICoreShortcodeData
		 */
		public static function instance()
        {
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}
			return self::$_instance;
		}

        public function setParam($key, $param)
        {
            self::$currentParam[$key] = $param;
        }

        public function pushToParam($id, $key, $value)
        {
            if ( !isset(self::$currentParam[$id]) || !isset(self::$currentParam[$id][$key]) ) {
                throw new Exception("You're trying to set a key that doesn't exist. ({$key}/{$id})");
            }
            self::$currentParam[$id][$key][] = $value;
        }

        public function getParam($key = null)
        {
            if ( !$key ) {
                return self::$currentParam;
            }
            return self::$currentParam[$key];
        }
    }

}

function ShortcodeData() {
    return ICoreShortcodeData::instance();
}