<?php
session_start();
include("../db.php");
$message = "";
$message_type = "";
if(!isset($_SESSION["user_id"])){
    header("Location: ../farmer_login.php");
    exit();
}

if ($_SESSION["user_role"] !== "farmer"){
    header("Location: ../farmer_login.php");
    exit();
}

$farmer_id = $_SESSION["user_id"];
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $crop_name=$_POST["crop_name"];
    $quantity=$_POST["quantity"];
    $unit=$_POST["unit"];
    $expected_price=$_POST["expected_price"];
    $district=$_POST["district"];
    $description=$_POST["description"];

    $crop_image_name=rand(1000,100000)."-".$_FILES["crop_image"]["name"];
    $crop_image_size=$_FILES["crop_image"]["size"];
    $crop_image_type=$_FILES["crop_image"]["type"];
    $temp_folder=$_FILES["crop_image"]["tmp_name"];
    if(!is_dir("../img")){
    mkdir("../img");
    }
    $destination_folder = "../img/";   
 
if (empty($crop_name) || empty($quantity) || empty($unit) || empty($expected_price) || empty($district)) {
        $message = "Please fill all required fields.";
        $message_type = "error";
    } else {
if(move_uploaded_file($temp_folder,$destination_folder.$crop_image_name)){
    
    
    $sql="insert into crops 
    (farmer_user_id, crop_name, quantity, unit, expected_price, district, crop_image, description, status)
        values ('$farmer_id','$crop_name','$quantity','$unit','$expected_price','$district','$crop_image_name','$description','available') ";
    
    $result=mysqli_query($conn,$sql);

    /* if($result){
    //echo "data inserted";
    }
    else {
        echo"not insert"; 
    } */
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Crop</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f7f9;
            padding:30px;
            margin:0;
        }
        .navbar{
            background:royalblue;
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            margin:0;
        }

        .navbar a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-weight:bold;
        }
        .container{
            width:90%;
            max-width:800px;
            margin:30px auto;
        }
        .form_box{
            max-width:700px;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        h2{
            margin-top:0;
            color:royalblue;
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-top:12px;
            margin-bottom:6px;
            font-weight:bold;
        }

        input, select, textarea{
            width:100%;
            padding:10px;
            border:1px solid #ccc;
            border-radius:6px;
            box-sizing:border-box;
        }

        textarea{
            resize:vertical;
            min-height:100px;
        }

        .btn{
            margin-top:20px;
            padding:12px 18px;
            background:royalblue;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
        }

        .btn:hover{
            background:darkblue;
        }

        .message{
            margin-bottom:15px;
            padding:10px;
            border-radius:6px;
        }

        .success{
            background:#d8f3dc;
            color:#1b4332;
        }

        .error{
            background:#ffe5e5;
            color:#b00020;
        }
        .back_link{
            display:inline-block;
            margin-top:15px;
            color:royalblue;
            text-decoration:none;
            font-weight:bold;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>AgriConnect</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="my_crops.php">My Crops</a>
            <a href="requests.php">Requests</a>
            
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
    <div class="form_box">
        <h2>Add Crop</h2>
        

            <?php if (!empty($message)) { ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>
        <form method="POST" action="" enctype="multipart/form-data">
            <label>Crop Name</label>
            <input type="text" name="crop_name" id="crop_name" required>
            <label>Quantity</label>
            <input type="number" name="quantity" id="quantity" required>
            <label>Unit *</label>
            <select name="unit" id="unit" required>
                <option value=""disabled selected>Select</option>
                <option value="kg">Kg</option>
                <option value="ton">Ton</option>
                <option value="bag">Bag</option>
                <option value="quintal">Quintal</option>
            </select>
            <label>Expected Price *</label>
            <input type="number" name="expected_price" id="expected_price" required>
            <label>District *</label>
            <input type="text" name="district" id="district" required>
            <label>Crop Image</label>
            <input type="file" name="crop_image" id="crop_image" accept=".jpg,.jpeg,.png,.webp">
            <label>Description</label>
            <textarea name="description" id="description" placeholder="Enter crop details..."></textarea>

            <button type="submit" class="btn">Add Crop</button>
        </form>
        <a href="dashboard.php" class="back_link">← Back to Dashboard</a>
    </div>
    </div>
</body>
</html>