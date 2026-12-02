<?php
get_header();
?>

<div class="page-container">
  

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <h1><?php the_title(); ?></h1>

            <?php the_content();
            echo " this is for testing";
            endwhile; ?>

    <?php else : ?>

        <p>Page not found.</p>

    <?php endif; ?>

    </div>

<?php
get_footer();
?>