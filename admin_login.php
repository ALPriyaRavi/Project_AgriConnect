<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Log-in Page        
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
    <form id="login_form">
    User Name: <input type="text" id="user_name" placeholder="Enter User Name" required>
    Pass Word: <input type="password" id="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
    <p id="message"></p>
    </form>
    </div>
    <script>
        document.getElementById("login_form").addEventListener("submit",function (e){
            e.preventDefault();

            let username = document.getElementById("user_name").value;
            let password = document.getElementById("password").value;
            let message = document.getElementById("message");

            let correctUsername = "admin";
            let correcctPassword = "123456";

            if((username=== correctUsername)&&(password===correcctPassword)){
                /* message.textContent = "Login Successful";
                message.className = "success"; */
                // Navigate to next page
            window.location.href = "admin_dashboard.php";
            }
            else{
                message.textContent = "Invalid Credentials";
                message.className = "error";
            }
        })
    </script>
</body>
</html>