<?php

        $args = array(
            'post_type'      => 'post',
            'category_name'  => 'news',
            'posts_per_page' => 3,
            'post__not_in'   => array($GLOBALS['featured_post_id'])

        );

        $news = new WP_Query($args);

        ?>

        <section class="latest-news">

            <h1>Latest News</h1>

            <?php
            $latest_posts = learn_get_posts(3, 'news');

            if ($news->have_posts()) :

                while ($news->have_posts()) :

                    $news->the_post();

                    get_template_part('template-parts/card');

                endwhile;

            else :

                echo '<p>No posts found.</p>';

            endif;
            ?>

        </section>

<?php wp_reset_postdata(); ?>
        

