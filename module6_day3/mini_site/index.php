
<?php

        // Include Required Files
        require_once __DIR__ . '/header.php';
        require_once __DIR__ . '/functions.php';


        // Convert Array into Service Objects
        $serviceObjects = learn_get_services($services);


        // Get URL Parameters
        $featured = $_GET["featured"] ?? "";
        $sort = $_GET["sort"] ?? "";


        // Featured Filter
        if ($featured == "1") {
            $filteredServices = [];

            foreach ($serviceObjects as $service) {
                if (learn_is_featured($service)) {
                    $filteredServices[] = $service;
                }
            }
        } else {
            $filteredServices = $serviceObjects;
            $featured = "";
        }


        // Price Sorting
        if ($sort == "price") {
            usort($filteredServices, function ($a, $b) {
                return $a->price <=> $b->price;
            });
        } else {
            $sort = "";
        }


        // Display Active Filter
        echo "<h2>Services Catalogue</h2>";

        echo "<p>Active Filter: " . htmlspecialchars($featured) . "</p>";
        echo "<p>Active Sort: " . htmlspecialchars($sort) . "</p>";


        // Filter and Sort Links
        echo '<p><a href="?featured=1">Featured Services</a></p>';
        echo '<p><a href="?sort=price">Sort by Price</a></p>';
        echo '<p><a href="index.php">Show All Services</a></p>';


        // Display Services
        if (empty($filteredServices)) {
            echo "<h3>No services available.</h3>";
        } else {
            echo "<div class='services'>";

            foreach ($filteredServices as $service) {
                require __DIR__ . '/parts/service-card.php';
            }

            echo "</div>";
        }


        // Include Footer
        require_once __DIR__ . '/footer.php';

?>
