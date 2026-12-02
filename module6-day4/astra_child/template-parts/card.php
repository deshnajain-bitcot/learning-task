<article class="post-card">

    <div class="post-card-image">

        <?php if (has_post_thumbnail()) : ?>

            <?php the_post_thumbnail('medium_large'); ?>

        <?php else : ?>

            <div class="no-image">
                No Image Available
            </div>

        <?php endif; ?>

    </div>

    <div class="post-card-content">

        <h2>
            <a href="<?php echo esc_url(get_permalink()); ?>">
                <?php echo esc_html(get_the_title()); ?>
            </a>
        </h2>

        <div class="post-card-meta">

            <span><?php echo esc_html(get_the_date('F j, Y')); ?></span>

            <span><?php echo esc_html(learn_reading_time()); ?></span>

        </div>

        <p>
            <?php the_excerpt(); ?>
        </p>

        <a class="read-more" href="<?php echo esc_url(get_permalink()); ?>">
            <?php esc_html_e('Read More', 'astra-child'); ?>
        </a>

    </div>

</article>
