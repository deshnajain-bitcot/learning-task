<?php

        // Task 3.4 - URL Parameters
          $services = [
            [
                "name" => "Web Design",
                "price" => 5000,
                "featured" => true
            ],
            [
                "name" => "SEO",
                "price" => 3000,
                "featured" => false
            ],
            [
                "name" => "WordPress Development",
                "price" => 8000,
                "featured" => true
            ],
            [
                "name" => "Hosting Setup",
                "price" => 0,
                "featured" => false
            ]
        ];


        // Get URL Values
        $featured = $_GET["featured"] ?? "";
        $sort = $_GET["sort"] ?? "";


        // Filter Featured Services
        if ($featured == "1") 
        {
            $filteredServices = [];

            foreach ($services as $service) {

                if ($service["featured"] == true) {
                    $filteredServices[] = $service;
                }

            }

        } else 
        {
            $filteredServices = $services;

        }


        // Sort by Price
        if ($sort == "price") 
        {
            usort($filteredServices, function ($a, $b) {
                return $a["price"] <=> $b["price"];
            });

        } 
        elseif ($sort != "") 
        {

            $sort = "";

        }


        // Display
        ?>

        <h1>Services</h1>
        <p>Active Filter: <?php echo htmlspecialchars($featured); ?></p>
        <p>Active Sort: <?php echo htmlspecialchars($sort); ?></p>

        <?php

        foreach ($filteredServices as $service) {
            echo "<div>";
            echo "<h3>" . htmlspecialchars($service["name"]) . "</h3>";
            echo "<p>Price: Rs. " . number_format($service["price"]) . "</p>";
            echo "</div><hr>";

        }

?>