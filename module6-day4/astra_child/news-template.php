
<?php
/*
Template Name: News Page
*/

        get_header();

        // Query arguments
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => 6,
            'category_name'  => 'news',
            'paged'          => get_query_var('paged')
        );

        // Create custom query
        $news_query = new WP_Query($args);
        ?>

        <h1>Latest News</h1>

        <?php
        if ($news_query->have_posts()) :

            while ($news_query->have_posts()) :
                $news_query->the_post();
        

              get_template_part('template-parts/card');

        
            endwhile;
        ?>

            <!-- Pagination -->
            <div class="pagination">

                <?php
                echo paginate_links(array(
                    'total'   => $news_query->max_num_pages,
                    'current' => get_query_var('paged') ? get_query_var('paged') : 1,
                ));
                ?>

            </div>

        <?php
        else :
            echo '<p>No news posts found.</p>';
        endif;

        
        wp_reset_postdata();

        get_footer();
?>
