<?php
get_header();
?>

<div class="blog-container">

    <h1>Our Blogs</h1>

    <?php if (have_posts()) : ?>

        <div class="post-grid">

            <?php while (have_posts()) : the_post(); 
                // echo "<pre>";

                // print_r( $post );
                //  echo the_title();
                // echo $post->post_title;
               

               get_template_part('template-parts/card'); 


            endwhile; ?>

        </div>

        <?php the_posts_pagination(); 
         else : ?>

        <p>No posts found.</p>

    <?php endif; 
    ?>



</div>

<?php
get_footer();
?>