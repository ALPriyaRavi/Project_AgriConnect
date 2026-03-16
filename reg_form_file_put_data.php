<?php
session_start();
include("db.php");

$user_name = $_POST["user_name"];
$email = $_POST["email"];
$district = $_POST["district"];
$phone = $_POST["phone"];
$password = $_POST["password"];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
//$confirm_password = $_POST["confirm_password"];
$role = $_POST["role"];

$village = isset($_POST["village"]) ? $_POST["village"]: "";
$company_name = isset($_POST["company_name"]) ? $_POST["company_name"]: "";

//$sql="insert into users value('1','$user_name',$email,'$phone','$password','$role')";
$sql_user="INSERT INTO users (name,email,phone,password,role)
VALUES (?,?,?,?,?)";
//$result_user=mysqli_query($conn,$sql_user);
$stmt = $conn->prepare($sql_user);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("sssss", $user_name,$email,$phone,$hashed_password,$role);

/* if($stmt->execute()){
echo "data inserted into user table";
}
else {
    echo"not inserted into user table"; 
}  */
if ($stmt->execute()){
    $user_id = mysqli_insert_id($conn); // get the ID of the last row inserted into a table that has AUTO_INCREMENT
    
    if($role === "farmer")
        {
            $sql_farmer="INSERT INTO farmers (user_id, village, district)
            VALUES ('$user_id','$village','$district')";
            $result_farmer=mysqli_query($conn,$sql_farmer);

            if($result_farmer){
            echo "data inserted into farmers table";
            }
            else {
                echo"not inserted into farmers table"; 
            }
        }
    else if($role === "buyer"){
            $sql_buyer="INSERT INTO buyers (user_id, company_name, district)
            VALUES ('$user_id','$company_name','$district')";
            $result_buyer=mysqli_query($conn,$sql_buyer);

            if($result_buyer){
            echo "data inserted into buyers table";
            }
            else {
                echo"not inserted into buyers table"; 
            }
    }
}
?>
