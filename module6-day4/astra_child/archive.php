
<?php
get_header();
?>


    <h1>
        <?php the_archive_title(); ?>
    </h1>
    
        <!-- Conditional -->
        <?php if (is_category()) : ?>
            <p>You are viewing posts from a category.</p>

        <?php elseif (is_tag()) : ?>
            <p>You are viewing posts with a particular tag.</p>

        <?php elseif (is_author()) : ?>
            <p>You are viewing posts by an author.</p>

        <?php endif; ?>
        
    <div class="post-grid">

      <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); 

         get_template_part('template-parts/card');
        endwhile; ?>

       <?php the_posts_pagination(); ?>

    <?php else : ?>

        <p>No posts found in this archive.</p>

        
    <?php 
    
    endif; 
     ?>
   </div>


<?php
get_footer();
?>
