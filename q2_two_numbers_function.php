<?php
function calcTwoNumbers($num1, $num2) {
    $product = $num1 * $num2;
    $difference = $num1 - $num2;
    $division = $num2 != 0 ? $num1 / $num2 : "Cannot divide by zero";

    echo "Product: $product\n";
    echo "Difference: $difference\n";
    echo "Division: $division\n";
}

calcTwoNumbers(10, 5);
