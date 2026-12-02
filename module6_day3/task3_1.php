<?php

         echo "<h1>Functions</h1>";
        //format price
        echo "<h2>Function for format price</h2>";
        function format_price($amount, $currency='Rs. ')
        {
            return $currency.$amount;
        }

        echo format_price(500);
        echo "<br>";
        echo format_price(1000);
         echo "<br><hr>";

         // featured
        echo "<h2>Function for featured image</h2>";
        function is_featured($service)
        {
            if($service==true)
                return true;

            else
                return "0";
        }

        echo is_featured(true);
        echo "<br>";
        echo is_featured(false);
        echo "<br><hr>";


        //excerpt
        echo "<h2>Function for excerpt</h2>";
        function get_excerpt($text, $limit=100)
        {
            return substr($text, 0, $limit);
        }

        $description="PHP is a server scriptiong language used to create dynamic and interactive websites. PHP code runs on the server, processes user requests, and sends the resulting HTML to the browser.";

        echo get_excerpt($description,50);
        echo "...<hr>";

        //echo versus return
        echo "<h2>Function for echo & Return</h2>";
        function show_name()
        {
            echo "Display name using echo = disha <br>";
        }

        function get_name()
        {
            return "get name here = Deshna <br>";
        }

        echo show_name();

        $store=get_name();
        echo $store;

        //variable scope
        $price=100;
        function scope($price)
        {
            echo $price*3;
        }

       scope($price);



