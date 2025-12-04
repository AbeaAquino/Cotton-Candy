<?php 
$user = "Abea";
$pagbati = "Hello, " . $user;

$offer = array(
    "Cotton Candy",
    4,
    25,
    15
);

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset= "UTF-8">
        <title>Cotton Candy</title>
        <link rel = "stylesheet" href="styles.css">
    </head>
    <body>
        <?php require 'header.php'; ?>

        <div class ="saving">
            Save $<?php echo $saving; ?>
        </div>

        <div class = "content">
            <h2><?php echo $pagbati; ?></h2>

            <p>Buy a packs of <?php echo $offer[0]; ?> for $<?php echo $offer[1] * $offer[2]; ?></p>
            <p>Discounted Price: $<?php echo $offer_price; ?></p>
            <p>Regular Price: $<?php echo $reg_price; ?></p>
        </div>


        <?php require 'footer.php'; ?>
    </body>
</html>

