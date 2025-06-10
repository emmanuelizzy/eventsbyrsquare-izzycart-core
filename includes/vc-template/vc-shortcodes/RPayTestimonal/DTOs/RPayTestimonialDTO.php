<?php

if( ! class_exists('RPayTestimonialDTO') ) {

    class RPayTestimonialDTO
    {
        /** @var string $content */
        private $content;

        private $rating;


        /**
         * Holds the Author DTO class.
         *
         * @var RPayTestimonialAuthorDTO
         */
        public $author;

        /**
         * Create a new instance of this DTO class.
         *
         * @param string $content
         * @param RPayTestimonialAuthorDTO $author
         * @param integer $rating
         */
        public function __construct(string $content, RPayTestimonialAuthorDTO $author, int $rating)
        {
            $this->author = $author;
            $this->content = $content;
            $this->rating = $rating;
        }

        /**
         * Make a new instance of this DTO class.
         *
         * @param string $content
         * @param RPayTestimonialAuthorDTO $author
         * @param integer $rating
         * @return RPayTestimonialDTO
         */
        public static function make(string $content, RPayTestimonialAuthorDTO $author, int $rating): RPayTestimonialDTO
        {
            return new static($content, $author, $rating);
        }

        /**
         * Get the testimonial content.
         *
         * @return string
         */
        public function getContent(): string
        {
            return $this->content;
        }

        /**
         * Get the testimonial content.
         *
         * @return integer
         */
        public function getRating(): int
        {
            return $this->rating;
        }
    }

}