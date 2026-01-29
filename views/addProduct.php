<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product</title>
</head>
<body>

    <fieldset style="width: 360px;">
        <legend>ADD PRODUCT</legend>

        <form action="../controllers/addProductCheck.php" method="post" enctype="">
            <table>
                <tr>
                    <td>Name</td>
                </tr>
                <tr>
                    <td><input type="text" name="name" value=""></td>
                </tr>
                <tr>
                    <td>Buying Price</td>
                </tr>
                <tr>
                    <td><input type="text" name="buying_price" value=""></td>
                </tr>
                <tr>
                    <td>Selling Price</td>
                </tr>
                <tr>
                    <td><input type="text" name="selling_price" value=""></td>
                </tr>
                <tr>
                    <td><hr></td>
                </tr>
                <tr>
                    <td><input type="checkbox" name="display" value="Yes"> Display</td>
                </tr>
                <tr>
                    <td><hr></td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" name="submit" value="SAVE">
                        <a href="display.php">Display</a>
                    </td>
                </tr>
            </table>
        </form>
    </fieldset>

</body>
</html>
