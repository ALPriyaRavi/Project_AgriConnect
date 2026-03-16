<?php
session_start();
include("../db.php");
if(!isset($_SESSION["user_id"])){
    header("Location:../farmer_login.php");
    exit();
}
if($_SESSION["user_role"] !== "farmer"){
    header("Location:../farmer_login.php");
    exit();
}
$farmer_id=$_SESSION["user_id"];
$farmer_name=$_SESSION["user_name"];

$sql= "select * from crops WHERE farmer_user_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$farmer_id);
$stmt->execute();
$result= $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Crops</title>
    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#f4f7f9;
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
            width:95%;
            max-width:1200px;
            margin:30px auto;
        }

        .header_box{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            margin-bottom:20px;
        }
        .header-box h2{
            margin:0 0 10px 0;
            color:royalblue;
        }
         table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            border-radius:10px;
            overflow:hidden;
        }

        th, td{
            padding:12px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

        th{
            background:royalblue;
            color:white;
        }
        tr:hover{
            background:#f9f9f9;
        }

        img{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:8px;
        }
        .btn_add{
            display:inline-block;
            margin-top:10px;
            padding:10px 15px;
            background:royalblue;
            color:white;
            text-decoration:none;
            border-radius:6px;
        }

        .btn_delete{
            background:#dc3545;
            color:white;
            text-decoration:none;
            padding:8px 12px;
            border-radius:5px;
            display:inline-block;
        }
        
        .no_data{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>AgriConnect</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_crop.php">Add Crops</a>
            <a href="requests.php">Requests</a>
            
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
    <div class="header_box">
        <h2>My Crop</h2>
        <p>Welcome, <?php echo htmlspecialchars($farmer_name); ?> 👨‍🌾</p>
            <a href="add_crop.php" class="btn-add">+ Add New Crop</a>
    </div>
    </div>

    <?php if($result->num_rows > 0){ ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Crop Name</th>
            <th>Quantity</th>
            <th>Unit</th>
            <th>Expected Price</th>
            <th>District</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($row=$result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo ($row["id"]); ?></td>
            <td><?php if(!empty($row["crop_image"]) && file_exists("../img/".$row["crop_image"])){ ?>
                <img src="../img/<?php echo ($row["crop_image"]); ?>" alt="Crop Image">
                <?php } else{ ?>
                    No Image
                <?php }?>
            </td>
            <td><?php echo ($row["crop_name"]);?></td>
            <td><?php echo ($row["quantity"]);?></td>
            <td><?php echo ($row["unit"]);?></td>
            <td><?php echo ($row["expected_price"]);?></td>
            <td><?php echo ($row["district"]);?></td>
            <td><?php echo ($row["description"]);?></td>
            <td><?php echo ($row["status"]);?></td>
            <td>
                <a class ="btn_delete"
                    href="delete_crop.php?id=<?php echo $row["id"];?>"
                    onclick="return confirm('Are you sure you want to delete')">
                    Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } else { ?>
        <div class="no_data">
        <h3>No crops added yet.</h3>
        <p>Click "add New Crop" to create your first crop listing.</p>
        </div>
    <?php } ?>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>