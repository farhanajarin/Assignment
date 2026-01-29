<?php
require_once('db.php');

function addProduct($product){
    $con = getConnection();
    $sql = "insert into products values(null, '{$product['name']}', {$product['buying_price']}, {$product['selling_price']}, '{$product['display']}')";
    if(mysqli_query($con, $sql)){
        return true;
    }else{
        return false;
    }
}

function getAllDisplayYes(){
    $con = getConnection();
    $sql = "select * from products where display='Yes' order by id desc";
    $result = mysqli_query($con, $sql);
    $products = [];
    while($row = mysqli_fetch_assoc($result)){
        $products[] = $row;
    }
    return $products;
}

function getProductById($id){
    $con = getConnection();
    $sql = "select * from products where id={$id}";
    $result = mysqli_query($con, $sql);
    return mysqli_fetch_assoc($result);
}

function updateProduct($product){
    $con = getConnection();
    $sql = "update products set name='{$product['name']}', buying_price={$product['buying_price']}, selling_price={$product['selling_price']}, display='{$product['display']}' where id={$product['id']}";
    if(mysqli_query($con, $sql)){
        return true;
    }else{
        return false;
    }
}

function deleteProduct($id){
    $con = getConnection();
    $sql = "delete from products where id={$id}";
    if(mysqli_query($con, $sql)){
        return true;
    }else{
        return false;
    }
}

function searchByNameDisplayYes($key){
    $con = getConnection();
    $safeKey = mysqli_real_escape_string($con, $key);
    $sql = "select * from products where display='Yes' and name like '%{$safeKey}%' order by id desc";
    $result = mysqli_query($con, $sql);
    $products = [];
    while($row = mysqli_fetch_assoc($result)){
        $products[] = $row;
    }
    return $products;
}
?>
