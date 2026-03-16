<?php
session_start();
include("../db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["user_role"] !== "buyer") {
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION["user_id"];
$buyer_name = $_SESSION["user_name"];

/* Fetch all requests made by this buyer */
$sql = "SELECT 
            r.id AS request_id,
            r.quantity_needed,
            r.offered_price,
            r.message,
            r.status,
            c.crop_name,
            c.quantity AS available_quantity,
            c.unit,
            c.expected_price,
            c.district,
            u.name AS farmer_name,
            u.email AS farmer_email
        FROM requests r
        JOIN crops c ON r.crop_id = c.id
        JOIN users u ON c.farmer_user_id = u.id
        WHERE r.buyer_user_id = ?
        ORDER BY r.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests</title>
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
            max-width:1250px;
            margin:30px auto;
        }

        .header-box{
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
            vertical-align:middle;
        }

        th{
            background:royalblue;
            color:white;
        }

        tr:hover{
            background:#f9f9f9;
        }

        .status{
            padding:6px 10px;
            border-radius:20px;
            font-weight:bold;
            display:inline-block;
            min-width:90px;
        }

        .pending{
            background:#fff3cd;
            color:#856404;
        }

        .accepted{
            background:#d1e7dd;
            color:#0f5132;
        }

        .rejected{
            background:#f8d7da;
            color:#842029;
        }

        .no-data{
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
            <a href="browse_crops.php">Browse Crops</a>            
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="header-box">
            <h2>My Requests</h2>
            <p>Welcome, <?php echo ($buyer_name); ?> 🛒</p>
        </div>

        <?php if ($result->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>Request ID</th>
                    <th>Crop Name</th>
                    <th>Farmer Name</th>
                    <th>Farmer Email</th>
                    <th>Available Qty</th>
                    <th>Requested Qty</th>
                    <th>Expected Price</th>
                    <th>Offered Price</th>
                    <th>District</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo ($row["request_id"]); ?></td>
                        <td><?php echo ($row["crop_name"]); ?></td>
                        <td><?php echo ($row["farmer_name"]); ?></td>
                        <td><?php echo ($row["farmer_email"]); ?></td>
                        <td><?php echo ($row["available_quantity"]) . " " . ($row["unit"]); ?></td>
                        <td><?php echo ($row["quantity_needed"]) . " " . ($row["unit"]); ?></td>
                        <td>₹ <?php echo ($row["expected_price"]); ?></td>
                        <td>₹ <?php echo ($row["offered_price"]); ?></td>
                        <td><?php echo ($row["district"]); ?></td>
                        <td><?php echo ($row["message"]); ?></td>
                        <td>
                            <span class="status <?php echo ($row["status"]); ?>">
                                <?php echo ucfirst(($row["status"])); ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <div class="no-data">
                <h3>No requests sent yet.</h3>
                <p>Browse crops and send your first request.</p>
            </div>
        <?php } ?>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>