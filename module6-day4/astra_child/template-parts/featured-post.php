<?php

$args = array(
    'post_type'      => 'post',
    'category_name'  => 'featured',
    'posts_per_page' => 1
);

$featured = new WP_Query($args);

$featured_id = 0;

?>

<section class="featured-post">

    <h2>Featured Post</h2>

    <?php

    if ($featured->have_posts()) :

        while ($featured->have_posts()) :

            $featured->the_post();

            $featured_id = get_the_ID();

            get_template_part('template-parts/card');

        endwhile;

    else :

        echo '<p>No featured post found.</p>';

    endif;

    ?>

</section>

<?php

wp_reset_postdata();

// Store featured post ID for latest-news.php
$GLOBALS['featured_post_id'] = $featured_id;

?>