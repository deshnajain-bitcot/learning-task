
<?php

        // Services Array
        $services = [
            [
                "name" => "Web Design",
                "price" => 5000,
                "featured" => true,
                "description" => "Professional website design",
                "category" => "design"
            ],
            [
                "name" => "WordPress Development",
                "price" => 8000,
                "featured" => true,
                "description" => "WordPress websites",
                "category" => "development"
            ],
            [
                "name" => "SEO Optimization",
                "price" => 3000,
                "featured" => false,
                "description" => "Improve website ranking",
                "category" => "SEO"
            ],
            [
                "name" => "Website Maintenance",
                "price" => 2000,
                "featured" => true,
                "description" => "Website maintenance",
                "category" => "management"
            ],
            [
                "name" => "Logo Design",
                "price" => 1500,
                "featured" => false,
                "description" => "Creative logo design",
                "category" => "design"
            ],
            [
                "name" => "Hosting Setup",
                "price" => 0,
                "featured" => false,
                "description" => "Hosting configuration",
                "category" => "hosting"
            ],
            [
                "name" => "Plugin Installation",
                "price" => 1000,
                "featured" => true,
                "description" => "Plugin setup",
                "category" => "development"
            ],
            [
                "name" => "Website Backup",
                "price" => 500,
                "featured" => false,
                "description" => "Website backup service",
                "category" => "backup"
            ]
        ];


        // Service Class
        class Service {
            public $name;
            public $price;
            public $featured;
            public $description;
            public $category;

            public function __construct($name, $price, $featured, $description, $category) {
                $this->name = $name;
                $this->price = $price;
                $this->featured = $featured;
                $this->description = $description;
                $this->category = $category;
            }

            public function get_price_label() {
                if ($this->price == 0) {
                    return "Free";
                }

                return "Rs. " . number_format($this->price);
            }
        }


        // Function 1: Format Price
        function learn_format_price($amount, $currency = "Rs. ") {
            return $currency . number_format($amount);
        }


        // Function 2: Check Featured Service
        function learn_is_featured($service) {
            return $service->featured == true;
        }


        // Function 3: Get Excerpt
        function learn_get_excerpt($text, $limit = 100) {
            return substr($text, 0, $limit);
        }


        // Function 4: Convert Array into Service Objects
        function learn_get_services($serviceData) {
            $serviceObjects = [];

            foreach ($serviceData as $service) {
                $serviceObjects[] = new Service(
                    $service["name"],
                    $service["price"],
                    $service["featured"],
                    $service["description"],
                    $service["category"]
                );
            }

            return $serviceObjects;
        }

?>
