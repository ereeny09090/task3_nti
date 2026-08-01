<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice Calculator</title>
</head>
<body>

<form method="post" action="">
    Price: <input type="text" name="price"><br><br>
    Quantity: <input type="text" name="quantity"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];


    if (!is_numeric($price) || !is_numeric($quantity)) {
        echo "<p style='color:red'>You must enter numbers only.</p>";
    }
  
    elseif ($price < 0 || $quantity < 0) {
        echo "<p style='color:red'>Negative numbers are not allowed.</p>";
    } else {
        $total = $price * $quantity;

        if ($total < 1000) {
            $discountPercent = 10;
        } else {
            $discountPercent = 15;
        }

        $discountValue = $total * ($discountPercent / 100);
        $totalAfterDiscount = $total - $discountValue;

        echo "<p>Total before discount: $total</p>";
        echo "<p>Discount percentage: $discountPercent%</p>";
        echo "<p>Discount value: $discountValue</p>";
        echo "<p>Total after discount: $totalAfterDiscount</p>";
    }
}
?>

</body>
</html>
