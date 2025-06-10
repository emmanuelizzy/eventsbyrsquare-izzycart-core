<?php

if ( ! class_exists('ICoreRouter') ) {

    class ICoreRouter {

        protected $regex;

        protected $query;

        protected $position;

        /**
         * Get temlate part
         *
         * @param string|null $slug
         * @param string|null $name
         * @param array $params
         * @return void
         */
        public static function getTemplatePart($slug = null, $name = null, array $params = array()) {
            global $posts, $post, $wp_did_header, $wp_query, $wp_rewrite, $wpdb, $wp_version, $wp, $id, $comment, $user_ID;

            do_action("get_template_part_{$slug}", $slug, $name);
            $templates = array();
            if (isset($name))
                $templates[] = "{$slug}-{$name}.php";

            $templates[] = "{$slug}.php";

            $_template_file = locate_template($templates, false, false);

            if (is_array($wp_query->query_vars)) {
                extract($wp_query->query_vars, EXTR_SKIP);
            }
            extract($params, EXTR_SKIP);

            require_once($_template_file);
        }

        /**
         * What route to Send user
         *
         * @param string $regex
         * @param string $query
         * @param string $position
         * @return NbcaRouter
         */
        public function to($regex, $query, $position)
        {
            $this->regex = $regex;
            $this->query = $query;
            $this->position = $position;

            add_action('init', array($this, 'addRewriteRules') );
            add_filter('query_vars', array($this, 'addQueryVars') );

            return $this;
        }

        public function onRender( $function_to_add )
        {
            if ( ! is_callable($function_to_add) ) return;

            add_action('template_include', $function_to_add);
        }


        public function addRewriteRules()
        {
            add_rewrite_rule( $this->regex, $this->query, $this->position );
            flush_rewrite_rules(false);
        }

        public function addQueryVars($query_vars)
        {
            $url = $this->query;
            $urlComponent = wp_parse_url($url);
            wp_parse_str($urlComponent['query'], $queryParams);

            foreach ( array_keys($queryParams) as $query_var) {
                $query_vars[] = $query_var;
            }

            return $query_vars;
        }
    }

}

function iCoreRouter() {
    return new ICoreRouter();
}

iCoreRouter()->to(
    'pdf-readr?$',
    'index.php?pdf-readr',
    'top'
)->onRender(function($template){
    if (!isset($_GET['read']) && !isset($_GET['nonce'])) {
        return $template;
    }

    $pdfUrl = ic_decrypt($_GET['read']);
    $nonce = $_GET['nonce'];

    // Check the nonce for security
    if (!wp_verify_nonce($nonce, 'ic_stream_pdf_nonce')) {
        die('Hmmm! that\'s right, very interesting');
    }

    $allowed_domain = icSiteDomain() ;
    $file_domain = parse_url($pdfUrl, PHP_URL_HOST);

    if ($file_domain !== $allowed_domain) {
        abort404();
    }

    if (strtolower(pathinfo($pdfUrl, PATHINFO_EXTENSION)) !== 'pdf') {
        abort404();
    }

    // Check file existence and read permission
    if (!is_readable( untrailingslashit(ABSPATH) . wp_make_link_relative($pdfUrl) )) {
        die('File not found or inaccessible');
    }

    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . basename($pdfUrl) . '"');

    // Clear any previous output
    ob_clean();
    flush();

    // Read the PDF file's contents and output them
    readfile($pdfUrl);

    exit;
});
