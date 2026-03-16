<?php
session_start();
include("db.php");
$message = "";
$message_type = "";
$form_submitted = false;

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $form_submitted = true;

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if(empty($email)||empty($password)){
        $message = "Email and Password are required";
        $message_type = "error";
    }else{
        $sql = "SELECT id, name, email, password, role FROM users WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){
            $user = $result->fetch_assoc();

            if(password_verify($password, $user["password"])){
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_role"] = $user["role"];
                if ($_SESSION["user_role"] === "farmer") {
                    header("Location: farmer/dashboard.php");
                    exit();
                }else if ($_SESSION["user_role"] === "buyer"){
                header("Location: buyer/dashboard.php");
                exit();
                }
            }else{
                $message = "Incorrect Password";
                $message_type = "error";
            }
        }else{
            $message = "No account found with this email";
            $message_type = "error";
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Log-in Page        
    </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 30px;
            width: 300px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #00c6ff;
        }
        .error {
            color: red;
            font-size: 14px;
            text-align: center;
        }


    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        
    <form id="login_form" method="POST" action="">
    Email: <input type="email" id="email" name="email" placeholder="Enter registered mail id" required>
    Password: <input type="password" id="password" name="password" placeholder="Enter password" required>
    <button type="submit">Login</button>
    
    </form>
    <?php if($form_submitted && !empty($message)){ ?>
        <p class="<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </p>
    <?php } ?>
    </div>
   <!--  <script>
        document.getElementById("login_form").addEventListener("submit",function (e){
            e.preventDefault();

            let email = document.getElementById("email").value;
            let password = document.getElementById("password").value;
            let message = document.getElementById("message");
        })
    </script> -->
</body>
</html>