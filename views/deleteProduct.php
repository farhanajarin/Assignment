<?php
    require_once('../models/productModel.php');

    if(!isset($_GET['id'])){
        header('location: display.php');
    }

    $id = (int)$_GET['id'];
    $product = getProductById($id);

    if(!$product){
        header('location: display.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Product</title>
</head>
<body>

    <fieldset style="width: 360px;">
        <legend>DELETE PRODUCT</legend>

        <p>Name: <?php echo $product['name']; ?></p>
        <p>Buying Price: <?php echo $product['buying_price']; ?></p>
        <p>Selling Price: <?php echo $product['selling_price']; ?></p>
        <p>Displayable: <?php echo $product['display']; ?></p>

        <hr>

        <form action="../controllers/deleteProductCheck.php" method="post" enctype="">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            <input type="submit" name="delete" value="Delete">
            <a href="display.php">Back</a>
        </form>
    </fieldset>

</body>
</html>
