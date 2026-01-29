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

    $checked = ($product['display'] == 'Yes') ? 'checked' : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product</title>
</head>
<body>

    <fieldset style="width: 360px;">
        <legend>EDIT PRODUCT</legend>

        <form action="../controllers/updateProductCheck.php" method="post" enctype="">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

            <table>
                <tr>
                    <td>Name</td>
                </tr>
                <tr>
                    <td><input type="text" name="name" value="<?php echo $product['name']; ?>"></td>
                </tr>
                <tr>
                    <td>Buying Price</td>
                </tr>
                <tr>
                    <td><input type="text" name="buying_price" value="<?php echo $product['buying_price']; ?>"></td>
                </tr>
                <tr>
                    <td>Selling Price</td>
                </tr>
                <tr>
                    <td><input type="text" name="selling_price" value="<?php echo $product['selling_price']; ?>"></td>
                </tr>
                <tr>
                    <td><hr></td>
                </tr>
                <tr>
                    <td><input type="checkbox" name="display" value="Yes" <?php echo $checked; ?>> Display</td>
                </tr>
                <tr>
                    <td><hr></td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" name="submit" value="SAVE">
                        <a href="display.php">Back</a>
                    </td>
                </tr>
            </table>
        </form>
    </fieldset>

</body>
</html>
