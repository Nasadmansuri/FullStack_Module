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
    require_once __DIR__ . "/functions.php";

    // Exercise 1: Display each category from an indexed array.
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    echo "<h4>Exercise 1: Product Categories</h4>";
    echo "<ul>";
    foreach ($categories as $category) {
        echo "<li>" . $category . "</li>";
    }
    echo "</ul>";

    // Exercise 2: Display fields from one associative product array.
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];
    echo "<h4>Exercise 2: Product Details</h4>";
    echo "<p>Name: " . $product["name"] . "</p>";
    echo "<p>Price: " . formatPrice($product["price"]) . "</p>";
    echo "<p>Stock: " . $product["stock"] . "</p>";

    // Exercise 3: Create a catalogue of products with consistent associative fields.
    $catalogue = [
        [
            "id" => 101,
            "name" => "Wireless Mouse",
            "category" => "Accessories",
            "price" => 850,
            "stock" => 12
        ],
        [
            "id" => 102,
            "name" => "USB-C Cable",
            "category" => "Accessories",
            "price" => 350,
            "stock" => 25
        ],
        [
            "id" => 103,
            "name" => "Laptop",
            "category" => "Computers",
            "price" => 65000,
            "stock" => 8
        ],
        [
            "id" => 104,
            "name" => "Smartphone",
            "category" => "Phones",
            "price" => 42000,
            "stock" => 15
        ],
        [
            "id" => 105,
            "name" => "Headphones",
            "category" => "Audio",
            "price" => 2500,
            "stock" => 20
        ]
    ];

    // Exercise 4: Display each catalogue product with foreach.
    echo "<h4>Exercise 4: Product List</h4>";
    echo "<ul>";
    foreach ($catalogue as $item) {
        echo "<li>" . $item["name"] . " - " . $item["category"]
            . " - Price: " . formatPrice($item["price"])
            . " - Stock: " . $item["stock"] . "</li>";
    }
    echo "</ul>";

    // Exercise 5: Filter and display products priced above 500.
    $highPricedProducts = array_filter($catalogue, function ($item) {
        return $item["price"] > 500;
    });
    echo "<h4>Exercise 5: Products Priced Above 500</h4>";
    echo "<ul>";
    foreach ($highPricedProducts as $item) {
        echo "<li>" . $item["name"] . " - Price: " . formatPrice($item["price"]) . "</li>";
    }
    echo "</ul>";

    // Exercise 6: Filter products with stock below 10 and display their names and stock.
    $lowStockProducts = array_filter($catalogue, function ($item) {
        return $item["stock"] < 10;
    });
    echo "<h4>Exercise 6: Products with Stock Below 10</h4>";
    echo "<ul>";
    foreach ($lowStockProducts as $item) {
        echo "<li>" . $item["name"] . " - Stock: " . $item["stock"] . "</li>";
    }
    echo "</ul>";

    // Exercise 7: Map the catalogue to an array of product names.
    $productNames = array_map(function ($item) {
        return $item["name"];
    }, $catalogue);
    echo "<h4>Exercise 7: Product Names</h4>";
    echo "<ul>";
    foreach ($productNames as $name) {
        echo "<li>" . $name . "</li>";
    }
    echo "</ul>";

    // Exercise 8: Map the catalogue to product name and price display strings.
    $productDisplayStrings = array_map(function ($item) {
        return $item["name"] . " - " . formatPrice($item["price"]);
    }, $catalogue);
    echo "<h4>Exercise 8: Product Names and Prices</h4>";
    echo "<ul>";
    foreach ($productDisplayStrings as $displayString) {
        echo "<li>" . $displayString . "</li>";
    }
    echo "</ul>";

    // Exercise 9: Calculate the total value of all stock.
    $totalStockValue = array_reduce($catalogue, function ($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);
    echo "<h4>Exercise 9: Total Stock Value</h4>";
    echo "<p>" . formatPrice($totalStockValue) . "</p>";

    // Exercise 10: Count products with stock greater than zero.
    $inStockProductCount = array_reduce($catalogue, function ($count, $item) {
        return $count + ($item["stock"] > 0 ? 1 : 0);
    }, 0);
    echo "<h4>Exercise 10: Products In Stock</h4>";
    echo "<p>" . $inStockProductCount . "</p>";

    // Exercise 11: Reverse a copy of the catalogue and compare its order.
    $reversedCatalogue = array_reverse($catalogue);
    echo "<h4>Exercise 11: Reversed Product Catalogue</h4>";
    echo "<p>Compared with the original list above, the product order is reversed.</p>";
    echo "<ul>";
    foreach ($reversedCatalogue as $item) {
        echo "<li>" . $item["name"] . " - " . $item["category"]
            . " - Price: " . formatPrice($item["price"])
            . " - Stock: " . $item["stock"] . "</li>";
    }
    echo "</ul>";

    // Exercise 13: Find and display products at or below the price limit.
    $productsUnderPrice = getProductsUnderPrice($catalogue, 1000);
    echo "<h4>Exercise 13: Products at or Below " . formatPrice(1000) . "</h4>";
    echo "<ul>";
    foreach ($productsUnderPrice as $item) {
        echo "<li>" . $item["name"] . " - " . formatPrice($item["price"]) . "</li>";
    }
    echo "</ul>";

    ?>
    