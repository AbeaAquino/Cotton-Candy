<?php 

$user = "Abea";
$greet = "Welcome back";

if ($user) {
    $greet = "Welcome back, " . $user;
}

$product = "Cotton Candy";

$cost = 10;
$totals = array();
for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost /100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset= "UTF-8">
        <title>The Cotton Candy Store - Products</title>
        <link rel = "stylesheet" href="styles.css">
    </head>
    <body>

    <?php require 'header.php'; ?>

    <div class = "content">
        <h2><?php echo $greet; ?></h2>
        <h2>COTTON CANDY DISCOUNTS</h2>

        <table>
            <tr>
                <th>PACKS</th>
                <th>PRICE</th>
            </tr>
            
            <?php foreach ($totals as $quantity => $price) {?>
            <tr>

            <td><?php echo $quantity; ?> <?php echo ($quantity == 1) ? 'pack' : 'packs' ; ?></td>
            <td>$<?php echo number_format($price, 2); ?></td>

            </tr>
        <?php } ?>
        </table>
    </div>

    <?php require 'footer.php'; ?>
    </body>
</html>




