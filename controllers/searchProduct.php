<?php
    require_once('../models/productModel.php');

    $key = isset($_POST['key']) ? $_POST['key'] : '';
    $products = searchByNameDisplayYes($key);
?>

<table border=1>
    <tr>
        <td>NAME</td>
        <td>PROFIT</td>
        <td></td>
        <td></td>
    </tr>

    <?php for($i=0; $i<count($products); $i++){ 
        $profit = (float)$products[$i]['selling_price'] - (float)$products[$i]['buying_price'];
    ?>
        <tr>
            <td><?php echo $products[$i]['name']; ?></td>
            <td><?php echo $profit; ?></td>
            <td><a href="../views/editProduct.php?id=<?php echo $products[$i]['id']; ?>">edit</a></td>
            <td><a href="../views/deleteProduct.php?id=<?php echo $products[$i]['id']; ?>">delete</a></td>
        </tr>
    <?php } ?>
</table>
