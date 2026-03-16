<?php
session_start();
include("../db.php");

if(!isset($_SESSION["user_id"])){
    header("Location: ../farmer_login.php");
}
if($_SESSION["user_role"] !== "farmer"){
    header("Location: ../farmer_login.php");
}
$farmer_id=$_SESSION["user_id"];
$crop_id=$_GET["id"];

/* Getting crop image */

$sql_img="select crop_image from crops WHERE id= ? AND farmer_user_id=?";
$stmt_img = $conn->prepare($sql_img);
$stmt_img->bind_param("ii",$crop_id, $farmer_id);
$stmt_img->execute();
$result_img= $stmt_img->get_result();

if($result_img->num_rows === 1){
    $row=$result_img->fetch_assoc();
    $image_name=$row["crop_image"];

    $sql_delete="delete from crops where id=? and farmer_user_id=?";
    $stmt_delete=$conn->prepare($sql_delete);
    $stmt_delete->bind_param("ii",$crop_id, $farmer_id);
    
    if($stmt_delete->execute()){
        if(!empty($image_name) && file_exists("../img/".$image_name)){
            unlink("../img/".$image_name);
        }
        $stmt_delete->close();
        $stmt_img->close();
        $conn->close();
        header("Location: my_crops.php");
        
    }
}
?>