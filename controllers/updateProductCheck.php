<?php
    require_once('../models/productModel.php');

    if(isset($_POST['submit'])){

        $id = $_REQUEST['id'];
        $name = $_REQUEST['name'];
        $buying_price = $_REQUEST['buying_price'];
        $selling_price = $_REQUEST['selling_price'];
        $display = isset($_REQUEST['display']) ? 'Yes' : 'No';

        if($id == "" || $name == "" || $buying_price == "" || $selling_price == ""){
            echo "null submission!";
        }else{

            $product = [
                'id'=> (int)$id,
                'name'=> $name,
                'buying_price'=> (float)$buying_price,
                'selling_price'=> (float)$selling_price,
                'display'=> $display
            ];

            $status = updateProduct($product);

            if($status){
                header('location: ../views/display.php');
            }else{
                echo "db error!";
            }
        }
    }else{
        header('location: ../views/display.php');
    }
?>
