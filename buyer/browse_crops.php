<?php
session_start();
include("../db.php");
if(!isset($_SESSION["user_id"])){
    header("Location: ../login.php");
    exit();
}
if ($_SESSION["user_role"] !== "buyer") {
    header("Location: ../login.php");
    exit();
}
$buyer_name=$_SESSION["user_name"];
//Filter values
$search_crop = isset($_GET["crop_name"])? trim($_GET["crop_name"]):"";
$search_district = isset($_GET["district"])? trim($_GET["district"]):"";

//to get farmers name
$sql= "select crops.*, users.name as farmer_name
        from crops
        JOIN users on crops.farmer_user_id=users.id
        where crops.status='available'";

$params = [];
$types = "";

if(!empty($search_crop)){
    $sql .="AND crops.crop_name LIKE ?";
    $params[]="%".$search_crop."%";
    $types.="s";
}
if(!empty($search_district)){
    $sql .="AND crops.district LIKE ?";
    $params[]="%".$search_district."%";
    $types.="s";
}

$sql .="ORDER BY crops.id DESC";
$stmt = $conn->prepare($sql);
if(!empty($params)){
    $stmt->bind_param($type, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Crops</title>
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

        .header_box h2{
            margin:0 0 10px 0;
            color:royalblue;
        }

        .filter_box{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            margin-bottom:20px;
        }

        .filter_row{
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .filter_row input{
            flex:1;
            min-width:220px;
            padding:10px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        .filter_row button,
        .filter_row a{
            padding:10px 15px;
            border:none;
            border-radius:6px;
            text-decoration:none;
            cursor:pointer;
            font-size:14px;
        }

        .btn_search{
            background:royalblue;
            color:white;
        }

        .btn_reset{
            background:#6c757d;
            color:white;
        }

        .crop_grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
            gap:20px;
        }

        .crop_card{
            background:white;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            overflow:hidden;
        }

        .crop_card img{
            width:100%;
            height:200px;
            object-fit:cover;
        }

        .crop_content{
            padding:15px;
        }

        .crop_content h3{
            margin-top:0;
            color:royalblue;
        }

        .crop_content p{
            margin:8px 0;
        }

        .btn_request{
            display:inline-block;
            margin-top:10px;
            padding:10px 15px;
            background:royalblue;
            color:white;
            text-decoration:none;
            border-radius:6px;
        }

        .btn_request:hover{
            background:darkblue;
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
            <a href="my_requests.php">My Requests</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="header_box">
            <h2>Browse Crops</h2>
            <p>Welcome <?php echo($buyer_name) ?> 🛒</p>
        </div>
    
    <div class="filter_box">
        <form method="GET" action="">
            <div class="filter_row">
                <input type="text" name="crop_name" placeholder="Search by crop name"
                value="<?php echo($search_crop); ?>">

                <input type="text" name="district" placeholder="Search by district"
                value="<?php echo($search_district); ?>">
                
                <button type="submit" class="btn_search">Search</button>
                <a href="browse_crop.php" class="btn_reset">Reset</a>
            </div>
        </form>
    </div>
    <?php if($result->num_rows >0){?>
        <div class="crop_grid">
            <?php while($row=$result->fetch_assoc()) {?>
                <div class="crop_card">
                    <?php if(!empty($row["crop_image"]) && file_exists("../img/" . $row["crop_image"])) {?>
                        
                        <img src="../img/<?php echo($row["crop_image"])?>" alt="crop_imge">
                    <?php }?>
                    <div class="crop_content">
                        <h3><?php echo ($row["crop_name"]);?></h3>
                        <p><strong>Farmer </strong><?php echo $row["farmer_name"];?></p>
                        <p><strong>Quantity </strong><?php echo $row["quantity"];?></p>
                        <p><strong>Price </strong><?php echo $row["expected_price"];?></p>
                        <p><strong>District </strong><?php echo $row["district"];?></p>
                        <p><strong>Description </strong><?php echo $row["description"];?></p>

                        <a href="send_request.php?crop_id=<?php echo $row["id"]?>" class="btn_request">Send Request</a>
                    </div>
                </div>
            <?php }?>
        </div>
    <?php } else {?>
        <div class="no_data">
            <h3>No crops found.</h3>
            <p>Try a different crop name or district.</p>
        </div>
    <?php }?>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>