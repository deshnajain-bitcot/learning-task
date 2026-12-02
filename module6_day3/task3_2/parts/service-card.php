<div class="card">

    <h3><?php echo htmlspecialchars($service["name"]); ?></h3>

    <?php if ($service["featured"] == true) : ?>
        <span class="featured">Featured Service</span>
    <?php else : ?>
        <span class="regular">Regular Service</span>
    <?php endif; ?>

    <p><?php echo htmlspecialchars($service["description"]); ?></p>

    <p class="price">
        <?php
        if ($service["price"] == 0) {
            echo "Free";
        } else {
            echo "₹" . number_format($service["price"]);
        }
        ?>
    </p>

    <p>Category: <?php echo htmlspecialchars($service["category"]); ?></p>

</div>