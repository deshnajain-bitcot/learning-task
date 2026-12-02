<?php
/*
Template Name: Query template
*/

get_header();

        // Step 1: Create WP_Query arguments
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
        );

        // Step 2: Create query object
        $query = new WP_Query($args);
        ?>

        <div class="container">

            <h1>WP_Query Argument Experiments</h1>

            <?php if ($query->have_posts()) : ?>

                <?php while ($query->have_posts()) : 
                    $query->the_post(); ?>

                    <br>
                    <h2><?php the_title(); ?></h2>
                    <hr>

                <?php endwhile; ?>

            <?php else : ?>

                <p>No posts found.</p>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

          

            
            <h3>SQL Query</h3>

            <br>
            <?php echo esc_html($query->request); ?>

        </div>

<?php get_footer(); ?>