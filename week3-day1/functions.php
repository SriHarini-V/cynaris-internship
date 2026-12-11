
<?php

function greetUser($name) {
    return "Welcome, " . htmlspecialchars($name);
}

function calculateTotal($price, $quantity) {
    return $price * $quantity;
}

function checkResult($mark) {
    if ($mark >= 50) {
        return "Pass";
    }
    return "Fail";
}

echo "<h2>PHP Functions</h2>";

echo greetUser("Harini") . "<br>";

echo "Total: " . calculateTotal(500, 2) . "<br>";

echo "Result: " . checkResult(85);

?>
