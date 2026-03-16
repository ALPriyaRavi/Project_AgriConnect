<?php
session_start();
include("../db.php");

/* Check login */
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

/* Check role */
if ($_SESSION["user_role"] !== "farmer") {
    header("Location: ../login.php");
    exit();
}

$farmer_id = $_SESSION["user_id"];
$farmer_name = $_SESSION["user_name"];

/* Total crops added by this farmer */
$sql_crops = "SELECT COUNT(*) AS total_crops FROM crops WHERE farmer_user_id = ?";
$stmt_crops = $conn->prepare($sql_crops);
$stmt_crops->bind_param("i", $farmer_id);
$stmt_crops->execute();
$result_crops = $stmt_crops->get_result();
$row_crops = $result_crops->fetch_assoc();
$total_crops = $row_crops["total_crops"];

/* Total pending requests for this farmer's crops */
$sql_requests = "SELECT COUNT(*) AS total_requests
                 FROM requests r
                 JOIN crops c ON r.crop_id = c.id
                 WHERE c.farmer_user_id = ? AND r.status = 'pending'";
$stmt_requests = $conn->prepare($sql_requests);
$stmt_requests->bind_param("i", $farmer_id);
$stmt_requests->execute();
$result_requests = $stmt_requests->get_result();
$row_requests = $result_requests->fetch_assoc();
$total_requests = $row_requests["total_requests"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard</title>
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
            width:90%;
            max-width:1100px;
            margin:30px auto;
        }

        .welcome-box{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }

        .welcome-box h3{
            margin:0 0 8px 0;
            color:royalblue;
        }

        .cards{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:30px;
        }

        .card{
            flex:1;
            min-width:220px;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }

        .card h3{
            margin:0;
            color:royalblue;
            font-size:20px;
        }

        .card p{
            font-size:28px;
            margin:15px 0 0 0;
            font-weight:bold;
        }

        .actions{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
            gap:20px;
        }

        .action-box{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }

        .action-box h4{
            color:royalblue;
            margin-bottom:10px;
        }

        .action-box a{
            display:inline-block;
            margin-top:10px;
            padding:10px 15px;
            background:royalblue;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        .action-box a:hover{
            background:darkblue;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>AgriConnect - Farmer Dashboard</h2>
        <div>
            <a href="../index.php">Home</a>
            
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="welcome-box">
            <h3>Welcome, <?php echo ($farmer_name); ?> 👨‍🌾</h3>
            <p>Manage your crop listings and buyer requests from one place.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Crops</h3>
                <p><?php echo $total_crops; ?></p>
            </div>

            <div class="card">
                <h3>Pending Requests</h3>
                <p><?php echo $total_requests; ?></p>
            </div>
        </div>

        <div class="actions">
            <div class="action-box">
                <h4>Add Crop</h4>
                <p>Create a new crop listing for buyers.</p>
                <a href="add_crop.php">Add Crop</a>
            </div>

            <div class="action-box">
                <h4>My Crops</h4>
                <p>View and manage all your crop listings.</p>
                <a href="my_crops.php">View Crops</a>
            </div>

            <div class="action-box">
                <h4>Buyer Requests</h4>
                <p>Check requests sent by buyers.</p>
                <a href="requests.php">View Requests</a>
            </div>

        </div>

    </div>

</body>
</html>