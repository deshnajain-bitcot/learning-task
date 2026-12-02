
<?php
get_header();
?>

    <h1>
        Search Results for:
        <?php echo esc_html(get_search_query()); ?>
    </h1>

    <?php if (is_search()) : ?>
    <p>Here are your search results.</p>
    <?php endif; ?>



     <div class="post-grid">
    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); 

        get_template_part('template-parts/card');
            
         endwhile; 
         the_posts_pagination(); ?>

  <?php else : ?>

        <p>No results found for your search.</p>

    <?php endif; ?>
    </div>


<?php
get_footer();
?>
