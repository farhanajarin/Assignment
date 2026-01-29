<?php
    require_once('../models/productModel.php');
    $products = getAllDisplayYes();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Display</title>
</head>
<body>

    <fieldset style="width: 520px;">
        <legend>SEARCH</legend>

        <input type="text" name="key" id="key" value="">
        <input type="button" value="Search By Name" onclick="search()">
        <br><br>

        <div id="result">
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
                        <td><a href="editProduct.php?id=<?php echo $products[$i]['id']; ?>">edit</a></td>
                        <td><a href="deleteProduct.php?id=<?php echo $products[$i]['id']; ?>">delete</a></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </fieldset>

    <br>
    <a href="addProduct.php">Add Product</a>

    <script>
        function search(){
            let key = document.getElementById('key').value;

            let xhttp = new XMLHttpRequest();
            xhttp.open('POST', '../controllers/searchProduct.php', true);
            xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhttp.send('key='+encodeURIComponent(key));
            xhttp.onreadystatechange = function (){
                if(this.readyState == 4 && this.status == 200) {
                    document.getElementById('result').innerHTML = this.responseText;
                }
            }
        }
    </script>

</body>
</html>
