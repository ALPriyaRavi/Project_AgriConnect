<?php
session_start();
include("../db.php");

$message = "";
$message_type = "";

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

if (!isset($_GET["crop_id"]) || empty($_GET["crop_id"])) {
    header("Location: browse_crops.php");
    exit();
}

$crop_id = $_GET["crop_id"];

/* Fetch crop details */
$sql_crop = "SELECT crops.*, users.name AS farmer_name
             FROM crops
             JOIN users ON crops.farmer_user_id = users.id
             WHERE crops.id = ? AND crops.status = 'available'";

$stmt_crop = $conn->prepare($sql_crop);
$stmt_crop->bind_param("i", $crop_id);
$stmt_crop->execute();
$result_crop = $stmt_crop->get_result();

if ($result_crop->num_rows !== 1) {
    header("Location: browse_crops.php");
    exit();
}

$crop = $result_crop->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($message)) {
    $quantity_needed = trim($_POST["quantity_needed"]);
    $offered_price = trim($_POST["offered_price"]);
    $request_message = trim($_POST["message"]);

    if (empty($quantity_needed) || empty($offered_price)) {
        $message = "Quantity needed and offered price are required.";
        $message_type = "error";
    } elseif ($quantity_needed <= 0 || $offered_price <= 0) {
        $message = "Quantity and price must be greater than 0.";
        $message_type = "error";
    } else {
        $sql_request = "INSERT INTO requests 
                        (crop_id, buyer_user_id, quantity_needed, offered_price, message, status)
                        VALUES (?, ?, ?, ?, ?, 'pending')";

        $stmt_request = $conn->prepare($sql_request);

        if (!$stmt_request) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt_request->bind_param(
            "iidds",
            $crop_id,
            $buyer_id,
            $quantity_needed,
            $offered_price,
            $request_message
        );

        if ($stmt_request->execute()) {
            $message = "Request sent successfully.";
            $message_type = "success";
        } else {
            $message = "Failed to send request: " . $stmt_request->error;
            $message_type = "error";
        }

        $stmt_request->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Request</title>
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
            max-width:900px;
            margin:30px auto;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            margin-bottom:20px;
        }

        h2{
            margin-top:0;
            color:royalblue;
        }

        .crop-details p{
            margin:8px 0;
        }

        .crop-image{
            width:100%;
            max-width:300px;
            height:220px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-top:12px;
            margin-bottom:6px;
            font-weight:bold;
        }

        input, textarea{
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

        .back-link{
            display:inline-block;
            margin-top:15px;
            color:royalblue;
            text-decoration:none;
            font-weight:bold;
        }

        .back-link:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>AgriConnect</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="browse_crops.php">Browse Crops</a>
            <a href="my_requests.php">My Requests</a>            
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="card">
            <h2>Selected Crop Details</h2>

            <?php if (!empty($crop["crop_image"]) && file_exists("../img/" . $crop["crop_image"])) { ?>
                <img src="../img/<?php echo ($crop["crop_image"]); ?>" alt="Crop Image" class="crop-image">
            <?php } else { ?>
                <p>No image available.</p>
            <?php } ?>

            <div class="crop-details">
                <p><strong>Crop Name: </strong> <?php echo ($crop["crop_name"]); ?></p>
                <p><strong>Farmer Name: </strong> <?php echo ($crop["farmer_name"]); ?></p>
                <p><strong>Available Quantity: </strong> <?php echo ($crop["quantity"]); ?> <?php echo ($crop["unit"]); ?></p>
                <p><strong>Expected Price: </strong> ₹ <?php echo ($crop["expected_price"]); ?></p>
                <p><strong>District: </strong> <?php echo ($crop["district"]); ?></p>
                <p><strong>Description: </strong> <?php echo ($crop["description"]); ?></p>
            </div>
        </div>

        <div class="card">
            <h2>Send Request</h2>
            <p>Welcome, <?php echo ($buyer_name); ?> 🛒</p>

            <?php if (!empty($message)) { ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo ($message); ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <label for="quantity_needed">Quantity Needed *</label>
                <input type="number" name="quantity_needed" id="quantity_needed" required>

                <label for="offered_price">Offered Price *</label>
                <input type="number" name="offered_price" id="offered_price" required>

                <label for="message">Message</label>
                <textarea name="message" id="message" placeholder="Write your request details..."></textarea>

                <button type="submit" class="btn">Send Request</button>
            </form>

            <a href="browse_crops.php" class="back-link">← Back to Browse Crops</a>
        </div>
    </div>

</body>
</html>

<?php
$stmt_crop->close();
$conn->close();
?>