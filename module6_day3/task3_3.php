
<?php

        class Services
        {
            public $name;
            public $price;
            public $featured;
            public $description;
            public $category;

        public function __construct($name, $price,$featured,$description,$category)
        {
                $this->name= $name;
                $this->price=$price;
                $this->featured=$featured;
                $this->description = $description;
                $this->category = $category;
            }
            // Method
            public function get_price_label()
            {
                if ($this->price == 0) {
                    return "Free";
                }

                return "Rs. " . number_format($this->price);
            }

        }

        //service array
        $services = [
            [
                "name" => "Web Design",
                "price" => 5000,
                "featured" => true,
                "description" => "Professional website design",
                "category" => "Design"
            ],
            [
                "name" => "SEO",
                "price" => 3000,
                "featured" => false,
                "description" => "Search engine optimization",
                "category" => "Marketing"
            ],
            [
                "name" => "Hosting Setup",
                "price" => 0,
                "featured" => true,
                "description" => "Website hosting setup",
                "category" => "Hosting"
            ]
        ];

            //creating object
            $serviceObjects = [];

            foreach ($services as $service) {

            $serviceObjects[] = new Services(
            $service["name"],
            $service["price"],
            $service["featured"],
            $service["description"],
            $service["category"]
            );

            }
            // Display Objects

            echo "<h2>Services</h2>";

            foreach ($serviceObjects as $service) {

                echo "<div>";

                echo "<h3>" . htmlspecialchars($service->name) . "</h3>";
                echo "<p>" . htmlspecialchars($service->description) . "</p>";
                echo "<p>Price: " . $service->get_price_label() . "</p>";
                echo "<p>Category: " . htmlspecialchars($service->category) . "</p>";
                echo "</div><hr>";

            }


            // Array vs Object

            echo "<h2>Array vs Object</h2>";
            echo "Array value: " . $services[0]["name"] . "<br>";
            echo "Object value: " . $serviceObjects[0]->name;


            // Convert Array into stdClass

            $convertedService = (object) $services[0];
            echo "<h2>stdClass Object</h2>";
            echo $convertedService->name;

?>



