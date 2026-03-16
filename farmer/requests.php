<?php
session_start();
include("../db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["user_role"] !== "farmer") {
    header("Location: ../login.php");
    exit();
}

$farmer_id = $_SESSION["user_id"];
$farmer_name = $_SESSION["user_name"];

$message = "";
$message_type = "";

/* Update request status */
if (isset($_GET["request_id"]) && isset($_GET["action"])) {
    $request_id = $_GET["request_id"];
    $action = $_GET["action"];

    if ($action == "accept") {
        $new_status = "accepted";
    } elseif ($action == "reject") {
        $new_status = "rejected";
    } else {
        $new_status = "";
    }

    if (!empty($new_status)) {
        $sql_update = "UPDATE requests r
                       JOIN crops c ON r.crop_id = c.id
                       SET r.status = ?
                       WHERE r.id = ? AND c.farmer_user_id = ?";

        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("sii", $new_status, $request_id, $farmer_id);

        if ($stmt_update->execute()) {
            $message = "Request status updated successfully.";
            $message_type = "success";
        } else {
            $message = "Failed to update request status.";
            $message_type = "error";
        }

        $stmt_update->close();
    }
}

/* Fetch all requests for this farmer's crops */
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
            u.name AS buyer_name,
            u.email AS buyer_email
        FROM requests r
        JOIN crops c ON r.crop_id = c.id
        JOIN users u ON r.buyer_user_id = u.id
        WHERE c.farmer_user_id = ?
        ORDER BY r.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Requests</title>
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

        .btn{
            display:inline-block;
            padding:8px 12px;
            border-radius:5px;
            text-decoration:none;
            color:white;
            margin:2px;
            font-size:14px;
        }

        .btn-accept{
            background:#198754;
        }

        .btn-accept:hover{
            background:#157347;
        }

        .btn-reject{
            background:#dc3545;
        }

        .btn-reject:hover{
            background:#bb2d3b;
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
            <a href="add_crop.php">Add Crop</a>
            <a href="my_crops.php">My Crops</a>            
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="header-box">
            <h2>Buyer Requests</h2>
            <p>Welcome, <?php echo ($farmer_name); ?> 👨‍🌾</p>
        </div>

        <?php if (!empty($message)) { ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo ($message); ?>
            </div>
        <?php } ?>

        <?php if ($result->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>Request ID</th>
                    <th>Crop Name</th>
                    <th>Available Qty</th>
                    <th>Buyer Name</th>
                    <th>Buyer Email</th>
                    <th>Requested Qty</th>
                    <th>Offered Price</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo ($row["request_id"]); ?></td>
                        <td><?php echo ($row["crop_name"]); ?></td>
                        <td><?php echo ($row["available_quantity"]) . " " . ($row["unit"]); ?></td>
                        <td><?php echo ($row["buyer_name"]); ?></td>
                        <td><?php echo ($row["buyer_email"]); ?></td>
                        <td><?php echo ($row["quantity_needed"]) . " " . ($row["unit"]); ?></td>
                        <td>₹ <?php echo ($row["offered_price"]); ?></td>
                        <td><?php echo ($row["message"]); ?></td>
                        <td>
                            <span class="status <?php echo ($row["status"]); ?>">
                                <?php echo ucfirst(($row["status"])); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row["status"] == "pending") { ?>
                                <a class="btn btn-accept"
                                   href="requests.php?request_id=<?php echo $row["request_id"]; ?>&action=accept"
                                   onclick="return confirm('Accept this request?');">
                                   Accept
                                </a>

                                <a class="btn btn-reject"
                                   href="requests.php?request_id=<?php echo $row["request_id"]; ?>&action=reject"
                                   onclick="return confirm('Reject this request?');">
                                   Reject
                                </a>
                            <?php } else { ?>
                                No Action
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <div class="no-data">
                <h3>No buyer requests yet.</h3>
                <p>Requests from buyers will appear here.</p>
            </div>
        <?php } ?>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>