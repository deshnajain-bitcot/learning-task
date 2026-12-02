<?php
get_header();
?>

<div class="single-post-container">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>
            <article>


          

                <?php if (has_post_thumbnail()) : ?>

                    <?php the_post_thumbnail('large'); ?>

                <?php else : ?>

                    <div class="no-image">
                        No Image Available
                    </div>

                <?php endif; ?>

            
                <h1><?php the_title(); ?></h1>
                <p>Published on: <?php echo esc_html(get_the_date()); ?></p>

                <p>Author: <?php echo esc_html(get_the_author()); ?></p>

                <?php the_content(); ?>

                <p> Categories: <?php the_category(', '); ?></p>

                <p> Tags: <?php the_tags('', ', ', ''); ?></p>

                <p>
                  <?php previous_post_link('%link', '< Previous Post'); ?>
                    |
                  <?php next_post_link('%link', 'Next Post >'); ?>
                 
                </p>
            </article>

        <?php endwhile; ?>

    <?php endif; ?>

</div>

<?php get_footer(); ?>
