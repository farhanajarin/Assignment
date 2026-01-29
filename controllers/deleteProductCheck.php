<?php
    require_once('../models/productModel.php');

    if(isset($_POST['delete'])){

        $id = $_REQUEST['id'];

        if($id == ""){
            echo "null submission!";
        }else{

            $status = deleteProduct((int)$id);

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
