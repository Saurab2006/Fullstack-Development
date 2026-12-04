<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        require_once "functions.php";
        echo "<h2>Exercise 1: Product Categories</h2>";
            $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    foreach ($categories as $category) {
        echo $category . "<br>";
    }
      //Associative Array
      echo "<h2>Exercise 2: Product Details using Associative array</h2>";

        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"];
         //Multi-Dimensional Array
         echo "<h2>Exercise 3 and 4: Product  catalogue and Product list using Multi-Dimensional array</h2>";
          $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Laptop", "category"=>"Electronics", "price"=>65000, "stock"=>5],
        ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>8],
        ["id"=>105, "name"=>"Smartphone", "category"=>"Phones", "price"=>35000, "stock"=>15]
    ];
    foreach ($products as $product) {
        echo "Product Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";

        echo "<hr>";
    }

    // Exercise 5: Filter products with price greater than 500
     echo "<h2>Exercise 5: Products Above Rs. 500</h2>";
    $expensiveProducts = array_filter($products, function($product) {
        return $product["price"] > 500;
    });

    foreach ($expensiveProducts as $product) {
        echo "Product: " . $product["name"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "<hr>";
    }


    echo "<h2>Exercise 6: Low Stock Products</h2>";
    $lowStockProducts = array_filter($products, function($product) {
        return $product["stock"] < 10;
    });
    foreach ($lowStockProducts as $product) {
        echo "Product: " . $product["name"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";
        echo "<hr>";
    }

    echo "<h2>Exercise 7: Product Names</h2>";
    $productNames = array_map(function($product) {
        return $product["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }

    echo "<h2>Exercise 8: Product Display Strings</h2>";
    $productDetails = array_map(function($product) {
        return $product["name"] . " - Rs. " . $product["price"];
    }, $products);
    foreach ($productDetails as $details) {
        echo $details . "<br>";
    }

 echo "<h2>Exercise 9: Total Stock Value</h2>";
    $totalStockValue = array_reduce($products, function($total, $product) {
        return $total + ($product["price"] * $product["stock"]);
    }, 0);
    echo "Total Stock Value: Rs. " . $totalStockValue;

     echo "<h2>Exercise 10: Available Products</h2>";
    $availableProducts = array_reduce($products, function($count, $product) {
        if ($product["stock"] > 0) {
            return $count + 1;
        }
        return $count;
    }, 0);

    echo "Total Available Products: " . $availableProducts;

     echo "<h2>Exercise 11: Reversed Product Catalogue</h2>";
    $reversedProducts = array_reverse($products);
    foreach ($reversedProducts as $product) {
        echo "Product Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";
        echo "<hr>";
    }

    echo "<h2>Exercise 12: Format Price</h2>";
    echo formatPrice(850);


     echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";
    $cheapProducts = getProductsUnderPrice($products, 1000);
    foreach ($cheapProducts as $product) {
        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: " . formatPrice($product["price"]) . "<br>";
        echo "<hr>";
    }


    ?>
</body>
</html>
