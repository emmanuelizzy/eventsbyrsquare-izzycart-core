<?php

if( ! class_exists('ICorePluralizer') ) {

    class ICorePluralizer
    {
        /**
         * Get the plural form of an English word.
         *
         * @param  string  $value
         * @param  int|array|\Countable  $count
         * @return string
         */
        public static function plural($value, $count = 2)
        {
            // If count is 1, return the singular form
            if ((is_numeric($count) && $count == 1) || (is_countable($count) && count($count) == 1)) {
                return $value;
            }

            return static::applyPluralRules($value);
        }

        /**
         * Get the singular form of an English word.
         *
         * @param  string  $value
         * @return string
         */
        public static function singular($value)
        {
            return static::applySingularRules($value);
        }

        /**
         * Apply pluralization rules to an English word.
         *
         * @param  string  $word
         * @return string
         */
        protected static function applyPluralRules($word)
        {
            // Common irregular words
            $irregular = [
                'child' => 'children',
                'person' => 'people',
                'man' => 'men',
                'woman' => 'women',
                'tooth' => 'teeth',
                'foot' => 'feet',
                'mouse' => 'mice',
                'goose' => 'geese',
            ];

            // Check for irregular words first
            if (array_key_exists(strtolower($word), $irregular)) {
                return $irregular[strtolower($word)];
            }

            // Common pluralization rules
            $rules = [
                '/(quiz)$/i' => '\1zes',           // quizzes
                '/^(ox)$/i' => '\1en',            // oxen
                '/([m|l])ouse$/i' => '\1ice',     // mice, louse
                '/(matr|vert|ind)(ix|ex)$/i' => '\1ices', // matrices, vertices
                '/(x|ch|ss|sh)$/i' => '\1es',     // boxes, matches
                '/([^aeiouy]|qu)y$/i' => '\1ies', // babies
                '/(hive)$/i' => '\1s',            // hives
                '/(?:([^f])fe|([lr])f)$/i' => '\1\2ves', // lives, wolves
                '/sis$/i' => 'ses',               // analyses
                '/([ti])um$/i' => '\1a',          // data
                '/(buffal|tomat)o$/i' => '\1oes', // tomatoes
                '/(bu)s$/i' => '\1ses',           // buses
                '/(alias|status)$/i' => '\1es',   // aliases, statuses
                '/(octop|vir)us$/i' => '\1i',     // octopi, viri
                '/(ax|test)is$/i' => '\1es',      // axes, testes
                '/s$/i' => 's',                   // no change (already plural)
                '/$/' => 's',                     // default: add "s"
            ];

            // Apply rules
            foreach ($rules as $pattern => $replacement) {
                if (preg_match($pattern, $word)) {
                    return preg_replace($pattern, $replacement, $word);
                }
            }

            return $word;
        }

        /**
         * Apply singularization rules to an English word.
         *
         * @param  string  $word
         * @return string
         */
        protected static function applySingularRules($word)
        {
            // Common irregular words
            $irregular = [
                'children' => 'child',
                'people' => 'person',
                'men' => 'man',
                'women' => 'woman',
                'teeth' => 'tooth',
                'feet' => 'foot',
                'mice' => 'mouse',
                'geese' => 'goose',
            ];

            // Check for irregular words first
            if (array_key_exists(strtolower($word), $irregular)) {
                return $irregular[strtolower($word)];
            }

            // Common singularization rules
            $rules = [
                '/(quiz)zes$/i' => '\1',            // quizzes -> quiz
                '/(matr)ices$/i' => '\1ix',         // matrices -> matrix
                '/(vert|ind)ices$/i' => '\1ex',     // vertices -> vertex
                '/^(ox)en$/i' => '\1',              // oxen -> ox
                '/(alias|status)es$/i' => '\1',     // aliases -> alias
                '/([octop|vir])i$/i' => '\1us',     // octopi -> octopus
                '/(cris|ax|test)es$/i' => '\1is',   // axes -> axis
                '/(shoe)s$/i' => '\1',              // shoes -> shoe
                '/(o)es$/i' => '\1',                // tomatoes -> tomato
                '/(bus)es$/i' => '\1',              // buses -> bus
                '/([m|l])ice$/i' => '\1ouse',       // mice -> mouse
                '/(x|ch|ss|sh)es$/i' => '\1',       // boxes -> box
                '/(m)ovies$/i' => '\1ovie',         // movies -> movie
                '/(s)eries$/i' => '\1eries',        // series -> series
                '/([^aeiouy]|qu)ies$/i' => '\1y',   // babies -> baby
                '/([lr])ves$/i' => '\1f',           // lives -> life
                '/(tive)s$/i' => '\1',              // tives -> tive
                '/(hive)s$/i' => '\1',              // hives -> hive
                '/([^f])ves$/i' => '\1fe',          // wolves -> wolf
                '/(^analy)ses$/i' => '\1sis',       // analyses -> analysis
                '/([ti])a$/i' => '\1um',            // data -> datum
                '/(n)ews$/i' => '\1ews',            // news -> news
                '/s$/i' => '',                      // default: remove trailing "s"
            ];

            // Apply rules
            foreach ($rules as $pattern => $replacement) {
                if (preg_match($pattern, $word)) {
                    return preg_replace($pattern, $replacement, $word);
                }
            }

            return $word;
        }
    }

}