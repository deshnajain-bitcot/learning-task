
<div class="card">

    <!-- Service Name -->
    <h3><?php echo htmlspecialchars($service->name); ?></h3>

    <!-- Featured Status -->
    <?php if (learn_is_featured($service)) : ?>
        <span class="featured">Featured Service</span>
    <?php else : ?>
        <span class="regular">Regular Service</span>
    <?php endif; ?>

    <!-- Service Description -->
    <p>
        <?php echo htmlspecialchars(learn_get_excerpt($service->description)); ?>
    </p>

    <!-- Service Price -->
    <p class="price">
        <?php echo htmlspecialchars($service->get_price_label()); ?>
    </p>

    <!-- Service Category -->
    <p>
        Category: <?php echo htmlspecialchars($service->category); ?>
    </p>

</div>
