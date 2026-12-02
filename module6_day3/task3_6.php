<?php

        // 1. Parse Error
        echo "Hello"


        // 2. Warning
        echo $username;

        echo "<br>";
        echo "PHP is still running";


        // 3. Fatal Error
        learn_unknown_function();

        echo "This line will not execute";


        // 4. Exception using try and catch
        try 
        {
            throw new Exception("Something went wrong");
        } 
        catch (Exception $e) 
        {
            echo "Error: " . $e->getMessage();
        }

        echo "<br>";
        echo "PHP is still running";


        // 5. Turn off error display
        ini_set("display_errors", 0);
        error_reporting(E_ALL);

        echo $username;


        // 6. Write a message to the error log
        error_log("This is my PHP debugging message");

        echo "Check your PHP error log";

?>