<?php

if ( ! defined( 'ABSPATH' ) )
	exit;

if ( ! class_exists('IzzycartAjax') ) {

    class IzzycartAjax {

        public function __construct()
        {

        }

        /**
         * Sendmunk Success Reponse
         *
         * @param string $message
         * @param array $data
         * @param integer $status_code
         * @return void
         */
        public function send_success_response(
            string $message,
            array $data = array(),
            int $status_code = 200
        ) {
            $response = array_merge(array(
                'status'    => 'success',
                'message'   => $message
            ), $data);

            return wp_send_json($response, $status_code);
        }

        /**
         * Sendmunk Error Reponse
         *
         * @param string $message
         * @param array $data
         * @param integer $status_code
         * @return void
         */
        public function send_error_response(
            string $message,
            array $data = array(),
            int $status_code = 422
        ) {
            $response = array_merge(array(
                'status'    => 'error',
                'message'   => $message
            ), $data);

            return wp_send_json($response, $status_code);
        }

    }

    new IzzycartAjax;
}
