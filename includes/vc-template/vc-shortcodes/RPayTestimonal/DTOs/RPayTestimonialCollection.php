<?php

require_once __DIR__ . '/RPayTestimonialAuthorDTO.php';
require_once __DIR__ . '/RPayTestimonialDTO.php';

if( ! class_exists('RPayTestimonialCollection') ) {

    class RPayTestimonialCollection extends ICoreCollection
    {
        /**
         * Create a new testimonial collection.
         *
         * @param iterable<TKey, TValue>|null  $items
         */
        public function __construct($items = [])
        {
            parent::__construct($items);
        }
    }

}