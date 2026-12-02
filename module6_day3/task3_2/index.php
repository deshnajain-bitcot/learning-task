<?php

        // Task 3.2 - Includes

        require_once 'header.php';
        require_once 'functions.php';

        // Empty Array Check

        if (empty($services)) 
        {
            echo "<h2>No services available currently.</h2>";

        } 
        else {

        // Summary

        $totalServices = count($services);
        $totalPrice = array_sum(array_column($services, "price"));

        $averagePrice = $totalPrice / $totalServices;

        echo "<div class='summary'>";

        echo "<h3>Showing $totalServices Services</h3>";

        echo "Average Price: ₹" . number_format($averagePrice, 2);

        echo "</div>";


        // Top 3 Featured Services

        $featuredServices = [];

        foreach ($services as $service) {

            if ($service["featured"] == true) {
                $featuredServices[] = $service;
            }
        }

        $topFeatured = array_slice($featuredServices, 0, 3);

        echo "<h2>Top 3 Featured Services</h2>";
        echo "<div class='services'>";

        foreach ($topFeatured as $service) 
            {
            require 'parts/service-card.php';
        }

        echo "</div>";


        // Sort Services by Price

        $sortedServices = $services;

        usort($sortedServices, function ($a, $b) {
            return $a["price"] <=> $b["price"];
        });


        // Display All Services

        echo "<h2>All Services (Lowest Price First)</h2>";

        echo "<div class='services'>";

        foreach ($sortedServices as $service) {
            require 'parts/service-card.php';
        }

        echo "</div>";

    }

    require_once 'footer.php';

?>
    

