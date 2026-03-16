<?php
session_start();
include("../db.php");
if(!isset($_SESSION["user_id"])){
    header("Location: ../login.php");
    exit();
}
if($_SESSION["user_role"] !== "buyer"){
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION["user_id"];
$buyer_name = $_SESSION["user_name"];

// Total request made by this buyer
$sql_req = "select count(*) as total_requests from requests where buyer_user_id= ? ";
$stmt_requests = $conn->prepare($sql_req);
$stmt_requests->bind_param("i",$buyer_id);
$stmt_requests->execute();
$result_req= $stmt_requests->get_result();
$row_req=$result_req->fetch_assoc();
$total_requests = $row_req["total_requests"];

// Accepted request count
$sql_accept= "select count(*) as total_accepted from requests where buyer_user_id = ? and status= 'accepted'";
$stmt_acc = $conn->prepare($sql_accept);
$stmt_acc->bind_param("i",$buyer_id);
$stmt_acc->execute();
$result_acc=$stmt_acc->get_result();
$row_acc=$result_acc->fetch_assoc();
$total_accepted= $row_acc["total_accepted"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Dashboard</title>
    <style>
        body{
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f7f9;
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

        .welcome_box{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }

        .welcome_box h3{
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

        .action_box{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }
        .action_box h4{
            color:royalblue;
            margin-bottom:10px;
        }

        .action_box a{
            display:inline-block;
            margin-top:10px;
            padding:10px 15px;
            background:royalblue;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        .action_box a:hover{
            background:darkblue;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>AgriConnect - Buyer Dashboard</h2>
        <div>
            <a href="../index.php">Home</a>
            <a href="browse_crops.php">Browse</a>
            <a href="my_requests.php">My Requests</a>            
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="welcome_box">
            <h3>Welcome, <?php echo ($buyer_name);?> 🛒</h3>
            <p>Browse crops and manage your purchase requests.</p>
        </div>
        <div class="cards">
            <div class="card">
                <h3>Total Requests</h3>
                <p><?php echo $total_requests; ?></p>
            </div>
            <div class="card">
                <h3>Accepted Requests</h3>
                <p><?php echo $total_accepted; ?></p>
            </div>
        </div>

        <div class="actions">
            <div class="action_box">
                <h4>Browse Crops</h4>
                <p>Search and view crops added by farmers.</p>
                <a href="browse_crops.php">Browse</a>
            </div>
            <div class="action_box">
                <h4>My Requests</h4>
                <p>Track the requests you sent to farmers.</p>
                <a href="my_requests.php">View Requests</a>
            </div>
            
        </div>
    </div>
</body>
</html>
<?php
$stmt_requests->close();
$stmt_acc->close();
$conn->close();
?>