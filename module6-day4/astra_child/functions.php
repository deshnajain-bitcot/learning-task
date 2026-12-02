<?php

     error_log('Child functions.php loaded');

        // Calculate post reading time
        function learn_reading_time()
        {
            $content = get_the_content();
            $words = str_word_count($content);
            $minutes = ceil($words / 100);
            return $minutes . ' min read';
        }

        //enqueue child theme
        function my_child_theme_styles() {

          wp_enqueue_style('my-child-style', get_stylesheet_uri());

        }

        add_action('wp_enqueue_scripts', 'my_child_theme_styles');


        //pre get post query
        function my_custom_posts( $query ) {

            // Do not run in admin dashboard
            if ( is_admin() ) {
                return;
            }

            // Only change the main query
            if ( $query->is_main_query() ) {

                // Show 6 posts on category pages
                if ( is_category() ) {
                    $query->set( 'posts_per_page', 6 );
                }

                if ( is_home() ) {
                    $query->set( 'cat', -5 );
                }

            }

        }

        add_action( 'pre_get_posts', 'my_custom_posts' );

     //function for custom query
      function learn_get_posts($count = 3, $category = 'news') {

        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => $count,
            'category_name'  => $category,
            'post_status'    => 'publish'
        );

        $query = new WP_Query($args);

        return $query;
     }